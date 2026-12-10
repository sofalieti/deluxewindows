"""Estimate a street-level point from public TIGER/Line address ranges."""

import re
from collections import defaultdict

from previous_jobs_address_points import address_key, crm_address_key, distance


def interpolate(points, fraction):
    lengths = [distance((a[1], a[0]), (b[1], b[0])) for a, b in zip(points, points[1:])]
    length = sum(lengths)
    if not length:
        return None
    offset = fraction * length
    for (x1, y1), (x2, y2), segment in zip(points, points[1:], lengths):
        if segment and offset <= segment:
            portion = min(1, offset / segment)
            return (y1 + (y2 - y1) * portion, x1 + (x2 - x1) * portion)
        offset -= segment
    return points[-1][1], points[-1][0]


class StreetRanges:
    def __init__(self):
        self.ranges = defaultdict(list)

    @classmethod
    def read(cls, directory, counties, jobs):
        import shapefile

        wanted = {
            key[1] for row in jobs
            if (key := crm_address_key(row["oceanside"])) and key[0].isdigit()
        }
        result = cls()
        fields = ["FULLNAME", "LFROMHN", "LTOHN", "RFROMHN", "RTOHN", "ZIPL", "ZIPR", "PARITYL", "PARITYR"]
        for county in sorted(counties):
            with shapefile.Reader(str(directory / f"tl_2025_06{county}_addrfeat.zip")) as county_data:
                # Read only geometries for streets that have at least one potential match.
                for record in county_data.iterRecords(fields=fields):
                    key = address_key("0", record["FULLNAME"])
                    if not key or key[1] not in wanted:
                        continue
                    ranges = []
                    for side in ("L", "R"):
                        start, end = record[side + "FROMHN"], record[side + "TOHN"]
                        postal = record["ZIP" + side]
                        if all(re.fullmatch(r"\d+", value or "") for value in (start, end, postal)):
                            ranges.append((int(start), int(end), postal, record["PARITY" + side]))
                    if not ranges:
                        continue
                    shape = county_data.shape(record.oid)
                    if len(shape.parts) == 1 and len(shape.points) >= 2:
                        result.ranges[key[1]].extend((*limits, shape.points) for limits in ranges)
        return result

    def locate(self, street, postal_codes, fallback):
        key = crm_address_key(street)
        if not key or not key[0].isdigit() or not postal_codes:
            return None
        number, road = int(key[0]), key[1]
        candidates = set()
        for start, end, postal, parity, points in self.ranges.get(road, ()):
            if postal not in postal_codes or not (min(start, end) <= number <= max(start, end)):
                continue
            if (parity == "O" and number % 2 == 0) or (parity == "E" and number % 2 == 1):
                continue
            point = interpolate(points, (number - start) / (end - start) if end != start else .5)
            if point and distance(point, fallback) <= 25_000:
                candidates.add(tuple(round(coord, 6) for coord in point))
        if not candidates or any(distance(a, b) > 100 for a in candidates for b in candidates):
            return None
        return min(sorted(candidates), key=lambda a: sum(distance(a, b) for b in candidates))
