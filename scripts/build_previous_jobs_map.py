"""Publish anonymized Bay Area project details from a private CRM export.

Run: python scripts/build_previous_jobs_map.py /path/to/private-export.csv --address-points /path/to/overture-address-points.csv --street-ranges /path/to/tiger
Download the public reference with download_previous_jobs_address_points.py.
The CRM addresses stay local and are never serialized.
"""

import argparse
import csv
import io
import json
import math
import re
import urllib.request
import zipfile
from collections import Counter, defaultdict
from datetime import datetime
from pathlib import Path

from previous_jobs_address_points import AddressPoints
from previous_jobs_street_ranges import StreetRanges

ROOT = Path(__file__).resolve().parents[1]
# GeoNames postal data (CC BY 4.0), via zauberware's pinned redistribution.
POSTAL_URL = (
    "https://raw.githubusercontent.com/zauberware/postal-codes-json-xml-csv/"
    "b10e9ee35a8ed552cb19733b71b047a2185a5a12/data/US.zip"
)
POSTAL_ATTRIBUTION = {
    "source": "https://www.geonames.org/",
    "name": "GeoNames",
    "license": "https://creativecommons.org/licenses/by/4.0/",
    "changes": "Postal coordinates filtered, rounded and aggregated with project counts.",
}
ADDRESS_ATTRIBUTION = {
    "name": "Overture Maps Foundation, address data distributed by OpenAddresses",
    "source": "https://docs.overturemaps.org/guides/addresses/",
    "license": "https://docs.overturemaps.org/attribution/#addresses",
    "changes": "Only matched point coordinates are retained; address text is omitted.",
}
STREET_ATTRIBUTION = {
    "name": "U.S. Census Bureau, 2025 TIGER/Line Address Range Features",
    "source": "https://www.census.gov/geographies/mapping-files/time-series/geo/tiger-line-file.html",
    "changes": "Approximate coordinates interpolated along matching street segments.",
}
BAY_COUNTIES = {"001", "013", "041", "055", "075", "081", "085", "095", "097"}
# Belvedere and Tiburon share ZIP 94920; GeoNames lists it under Tiburon.
SHARED_POSTAL_ZIPS = {"belvedere": "94920"}
ALIASES = {
    "la fayette": "Lafayette",
    "suisan city": "Suisun City",
    "kensington": "Kensington",
    "emerald hills": "Emerald Hills",
    "muir beach": "Muir Beach",
    "bay point": "Bay Point",
    "sleepy hollow": "Sleepy Hollow",
    "pacheco": "Pacheco",
    "marin city": "Marin City",
}


def normalize(value):
    return re.sub(r"[^a-z0-9]+", " ", value.lower()).strip()


def read_postal_reference():
    with urllib.request.urlopen(POSTAL_URL, timeout=30) as response:
        with zipfile.ZipFile(io.BytesIO(response.read())) as archive:
            return json.loads(archive.read("zipcodes.us.json"))


def coordinates(row):
    return round(float(row["latitude"]), 4), round(float(row["longitude"]), 4)


def representative(locations):
    points = sorted(locations)
    center = tuple(sum(axis) / len(points) for axis in zip(*points))
    return min(points, key=lambda point: math.dist(point, center))


def project_details(row):
    # Allowlist derived numbers only. No CRM IDs, exact dates or free text.
    result = {}
    try:
        result["year"] = datetime.strptime(row["Completed"].strip(), "%m/%d/%y").year
    except ValueError:
        pass
    for column in ("Windows", "Doors"):
        value = row[column].strip()
        if re.fullmatch(r"[0-9]+", value):
            result[column.lower()] = int(value)
    return result


def build(rows, postal, service_cities, address_points, street_ranges):
    us_zips = {row["zipcode"] for row in postal}
    bay_zips = {}
    city_points = defaultdict(set)
    city_zips = defaultdict(set)
    city_names = {}
    for row in postal:
        if row["state_code"] != "CA" or row["province_code"] not in BAY_COUNTIES:
            continue
        lat, lng = coordinates(row)
        if not (36.8 < lat < 39 and -124 < lng < -121):
            continue
        bay_zips.setdefault(row["zipcode"], row)
        name = normalize(row["place"])
        city_names.setdefault(name, row["place"])
        city_points[name].add((lat, lng))
        city_zips[name].add(row["zipcode"])

    projects = defaultdict(lambda: defaultdict(list))
    town_counts = Counter()
    town_locations = defaultdict(set)
    seen = set()
    stats = Counter()
    for row in rows:
        if row["Is completed"].strip().lower() != "yes":
            continue
        name = normalize(row["city"])
        match = re.fullmatch(r"(\d{5})(?:-\d{4})?", row["Zip"].strip())
        zip_code = match[1] if match else ""
        key = (row["Job number"].strip(), name, zip_code)
        if key in seen:
            stats["duplicates"] += 1
            continue
        seen.add(key)

        if zip_code in bay_zips:
            place = bay_zips[zip_code]
            location = coordinates(place)
            label = ALIASES.get(name) or service_cities.get(name) or city_names.get(name) or place["place"]
        elif zip_code not in us_zips and name in city_points:
            # Missing/invalid ZIP: count once at a representative point in the city.
            location = representative(city_points[name])
            label = service_cities.get(name, city_names[name])
            zip_code = ""
            stats["city_only"] += 1
        else:
            stats["outside_or_unknown"] += 1
            continue
        addr = row["oceanside"]
        municipality = row["city"] or label
        exact = address_points.locate(addr, municipality, zip_code, location)
        nearby = None if exact else street_ranges.locate(
            addr, {zip_code} if zip_code else city_zips[name], location
        )
        if nearby:
            exact = address_points.locate(addr, municipality, zip_code, location, street_estimate=nearby)
        precision = "address" if exact else ("street" if nearby else ("postal" if zip_code else "city"))
        location = exact or nearby or location
        stats[precision] += 1
        projects[(*location, precision)][label].append(project_details(row))
        town = normalize(label)
        town_counts[town] += 1
        town_locations[town].add(location)

    points = []
    for (lat, lng, precision), areas in sorted(projects.items()):
        points.append({
            "lat": lat, "lng": lng, "precision": precision, "count": sum(map(len, areas.values())),
            "areas": [
                {"city": city, "count": len(details),
                 "projects": sorted(details, key=lambda project: -project.get("year", 0))}
                for city, details in sorted(areas.items())
            ],
        })
    towns = {}
    for town in sorted(service_cities.keys() | town_counts.keys()):
        locations = city_points.get(town) or town_locations.get(town)
        if not locations and SHARED_POSTAL_ZIPS.get(town) in bay_zips:
            locations = [coordinates(bay_zips[SHARED_POSTAL_ZIPS[town]])]
        towns[town.replace(" ", "-")] = {
            "count": town_counts[town],
            **({"center": dict(zip(("lat", "lng"), representative(locations)))} if locations else {}),
        }
    return {"total": sum(town_counts.values()), "towns": towns, "points": points}, stats


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("export", type=Path)
    parser.add_argument("--address-points", required=True, type=Path, help="Local CSV of public Overture address points")
    parser.add_argument("--street-ranges", required=True, type=Path, help="Directory of public TIGER/Line ADDRFEAT ZIPs")
    args = parser.parse_args()
    service_areas = json.loads((ROOT / "database/data/service-area-regions.json").read_text(encoding="utf-8"))
    service_cities = {normalize(city["name"]): city["name"] for city in service_areas["cities"].values()}
    with args.export.open(encoding="utf-8-sig", newline="") as stream:
        rows = list(csv.DictReader(stream))
    payload, stats = build(
        rows, read_postal_reference(), service_cities,
        AddressPoints.read(args.address_points, rows), StreetRanges.read(args.street_ranges, BAY_COUNTIES, rows),
    )
    if not payload["points"]:
        raise SystemExit("No completed Bay Area jobs; the existing map data was not replaced.")
    output = ROOT / "public/data/previous-jobs.json"
    temporary = output.with_suffix(".json.tmp")
    points = ",\n".join(
        "  " + json.dumps(point, ensure_ascii=False, separators=(",", ":"))
        for point in payload["points"]
    )
    header = {key: value for key, value in payload.items() if key != "points"}
    header["postalAttribution"] = POSTAL_ATTRIBUTION
    header["addressAttribution"] = ADDRESS_ATTRIBUTION
    header["streetAttribution"] = STREET_ATTRIBUTION
    metadata = json.dumps(header, ensure_ascii=False, separators=(",", ":"))
    temporary.write_text(f'{metadata[:-1]},"points":[\n{points}\n]}}\n', encoding="utf-8")
    temporary.replace(output)
    print(f"{payload['total']} projects at {len(payload['points'])} map points; {dict(stats)}")


if __name__ == "__main__":
    main()
