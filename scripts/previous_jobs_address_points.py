"""Match CRM streets to public Overture address points without sending addresses."""

import csv
import math
import re
import unicodedata
from collections import defaultdict

STREET_WORDS = {
    "avenue": "ave", "boulevard": "blvd", "circle": "cir", "court": "ct",
    "drive": "dr", "highway": "hwy", "lane": "ln", "parkway": "pkwy",
    "place": "pl", "road": "rd", "street": "st", "terrace": "ter",
    "trail": "trl", "expressway": "expy", "square": "sq", "alley": "aly",
    "plaza": "plz", "ridge": "rdg", "view": "vw", "crossing": "xing",
    "grove": "grv", "point": "pt", "crescent": "cres", "saint": "st",
    "north": "n", "south": "s", "east": "e", "west": "w",
    "northeast": "ne", "northwest": "nw", "southeast": "se", "southwest": "sw",
    "first": "1st", "second": "2nd", "third": "3rd", "fourth": "4th",
    "fifth": "5th", "sixth": "6th", "seventh": "7th", "eighth": "8th",
    "ninth": "9th", "tenth": "10th",
}
SUFFIX_ALIASES = {"av": "ave", "bl": "blvd", "terr": "ter", "wy": "way", "al": "aly"}
DIRECTIONS = {"n", "s", "e", "w", "ne", "nw", "se", "sw"}
SUFFIXES = set(STREET_WORDS.values()) - DIRECTIONS - {"1st", "2nd", "3rd", "4th", "5th", "6th", "7th", "8th", "9th", "10th"}
SUFFIXES.update(("way", "park", "walk", "loop", "pass", "vista", "row"))

CITY_ALIASES = {
    "belvedere tiburon": "tiburon", "la fayette": "lafayette",
    "suisan city": "suisun city", "sf": "san francisco",
    "so san francisco": "south san francisco", "s san francisco": "south san francisco",
    "mt view": "mountain view", "saint helena": "st helena",
}


def words(value):
    ascii_value = unicodedata.normalize("NFKD", value).encode("ascii", "ignore").decode()
    return re.findall(r"[a-z0-9]+", ascii_value.lower().replace("'", ""))


def city_key(value):
    normalized = " ".join(words(value))
    return CITY_ALIASES.get(normalized, normalized)


def address_key(number, street):
    number = re.sub(r"\s+", "", number.lower())
    if not re.fullmatch(r"[0-9]+[a-z]?(?:[-/][0-9]+)?", number):
        return None
    tokens = words(street)
    if not tokens:
        return None
    if number.isdigit():
        number = str(int(number))
    tokens = [STREET_WORDS.get(token, token) for token in tokens]
    tokens = [re.sub(r"^0+(\d+(?:st|nd|rd|th))$", r"\1", token) for token in tokens]
    suffix = -2 if len(tokens) > 1 and tokens[-1] in DIRECTIONS else -1
    tokens[suffix] = SUFFIX_ALIASES.get(tokens[suffix], tokens[suffix])
    return number, " ".join(tokens)


def crm_address_key(value):
    street = re.split(r"[,#]|\s+(?:apt|suite|ste|unit)\.?\s+", value.strip(), maxsplit=1, flags=re.I)[0]
    match = re.fullmatch(r"(\d+[a-z]?(?:\s+\d+/\d+|[-/]\d+)?)\s+(.+)", street.strip(), flags=re.I)
    return address_key(*match.groups()) if match else None


def without_suffix(key):
    number, street = key
    tokens = street.split()
    suffix = len(tokens) - (2 if tokens[-1] in DIRECTIONS else 1)
    if suffix > 0 and tokens[suffix] in SUFFIXES:
        return number, " ".join(tokens[:suffix] + tokens[suffix + 1:])
    return key


def distance(lat_lng, other):
    # Local distance for short checks inside the Bay Area, in metres.
    return math.hypot(
        (lat_lng[0] - other[0]) * 111_200,
        (lat_lng[1] - other[1]) * 111_200 * math.cos(math.radians(lat_lng[0])),
    )


class AddressPoints:
    def __init__(self):
        self.candidates = defaultdict(set)
        self.bare_streets = defaultdict(set)

    @classmethod
    def read(cls, path, jobs):
        result = cls()
        targets = {key for row in jobs if (key := crm_address_key(row["oceanside"]))}
        bare_targets = {key for key in targets if key == without_suffix(key)}
        with path.open(encoding="utf-8-sig", newline="") as stream:
            for row in csv.DictReader(stream):
                key = address_key(row["number"], row["street"])
                if key is None:
                    continue
                bare = without_suffix(key)
                if key not in targets and bare not in bare_targets:
                    continue
                position = round(float(row["lat"]), 6), round(float(row["lng"]), 6)
                if not (36.8 < position[0] < 39 and -124 < position[1] < -121):
                    continue
                postal = re.match(r"\d{5}", row["postcode"])
                cities = frozenset(
                    city_key(name) for name in [row["postal_city"], *row["levels"].split("|")] if name
                )
                candidate = (postal[0] if postal else "", cities, position)
                if key in targets:
                    result.candidates[key].add(candidate)
                if key != bare and bare in bare_targets:
                    result.bare_streets[bare].add(candidate)
        return result

    def locate(self, street, city, zip_code, fallback, street_estimate=None):
        key = crm_address_key(street)
        city = city_key(city)
        candidates = defaultdict(set)
        for postal, cities, point in self.candidates.get(key) or self.bare_streets.get(key, ()):
            zip_match = bool(zip_code and postal == zip_code)
            city_match = bool(city and city in cities)
            if not (zip_match or city_match):
                continue
            # Guard against internally inconsistent source rows. Do not rank
            # close points by ZIP-centroid distance when the address is ambiguous.
            if distance(point, fallback) > (25_000 if zip_match else 20_000):
                continue
            candidates[2 * zip_match + city_match].add(point)

        if not candidates:
            return None
        points = sorted(candidates[max(candidates)])
        if street_estimate:
            corroborated = [point for point in points if distance(point, street_estimate) <= 80]
            points = corroborated or points
        if any(distance(a, b) > 60 for i, a in enumerate(points) for b in points[i + 1:]):
            return None
        # Unit/parcel records for the same building can differ by a few metres.
        return min(points, key=lambda a: sum(distance(a, b) for b in points))
