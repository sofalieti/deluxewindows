"""Export the public Bay Area address reference (never pass the CRM export here).

Install duckdb==1.4.4, then run this script with an output path outside the repo.
"""

import argparse
import urllib.request
import zipfile
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path

import duckdb

from build_previous_jobs_map import BAY_COUNTIES

SOURCE = "s3://overturemaps-us-west-2/release/2026-11-18.0/theme=addresses/type=address/*.parquet"
TIGER = "https://www2.census.gov/geo/tiger/TIGER2025/ADDRFEAT/"


def download_street_ranges(directory):
    directory.mkdir(parents=True, exist_ok=True)

    def download(county):
        destination = directory / f"tl_2025_06{county}_addrfeat.zip"
        temporary = destination.with_suffix(".tmp")
        with urllib.request.urlopen(TIGER + destination.name, timeout=60) as response:
            temporary.write_bytes(response.read())
        with zipfile.ZipFile(temporary) as archive:
            if destination.stem + ".shp" not in archive.namelist():
                raise ValueError(f"No address range layer for county {county}")
        temporary.replace(destination)

    with ThreadPoolExecutor(max_workers=6) as pool:
        list(pool.map(download, sorted(BAY_COUNTIES)))


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("output", type=Path)
    parser.add_argument("--street-ranges", type=Path, help="Also download the nine public TIGER/Line ZIPs to this directory")
    args = parser.parse_args()
    output = args.output
    with duckdb.connect() as db:
        db.execute("INSTALL httpfs; LOAD httpfs; SET s3_region='us-west-2'; SET enable_geoparquet_conversion=false;")
        query = """
            SELECT number, street, postal_city, postcode,
              array_to_string(list_transform(address_levels, l -> l.value), '|') AS levels,
              (bbox.ymin::double + bbox.ymax::double) / 2 AS lat,
              (bbox.xmin::double + bbox.xmax::double) / 2 AS lng
            FROM read_parquet(?)
            WHERE bbox.xmin BETWEEN -123.15 AND -121.18 AND bbox.ymin BETWEEN 36.82 AND 38.95
              AND country='US' AND number IS NOT NULL AND street IS NOT NULL
        """
        temporary = output.with_suffix(".tmp.csv")
        # DuckDB binds the COPY destination before parameters inside SELECT.
        count, = db.execute(f"COPY ({query}) TO ? (FORMAT CSV, HEADER)", [str(temporary), SOURCE]).fetchone()
        if not count:
            raise SystemExit("No public address points returned; no output was replaced.")
        temporary.replace(output)
        print(f"Downloaded {count:,} public address points.")
    if args.street_ranges:
        download_street_ranges(args.street_ranges)


if __name__ == "__main__":
    main()
