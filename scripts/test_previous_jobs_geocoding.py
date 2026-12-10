import unittest

from previous_jobs_address_points import AddressPoints, address_key, crm_address_key, without_suffix
from previous_jobs_street_ranges import StreetRanges, interpolate


class AddressTest(unittest.TestCase):
    def test_normalizes_local_suffixes_but_keeps_house_number_and_direction(self):
        crm = crm_address_key("1200 West Example Avenue #5")
        self.assertEqual(crm, address_key("01200", "W. Example Av"))
        self.assertNotEqual(crm, address_key("1200", "E Example Av"))
        self.assertNotEqual(crm, address_key("1202", "W Example Av"))
        self.assertEqual(crm_address_key("12 03rd Street"), address_key("12", "Third St"))
        self.assertIsNone(crm_address_key("P.O. Box 123"))

    def test_omitted_suffix_does_not_override_an_explicit_street_type(self):
        index = AddressPoints()
        point = (37.8, -122.3)
        key = without_suffix(address_key("42", "Example St"))
        index.bare_streets[key].add(("94601", frozenset({"oakland"}), point))
        self.assertEqual(index.locate("42 Example", "Oakland", "94601", point), point)
        self.assertIsNone(index.locate("42 Example Avenue", "Oakland", "94601", point))

    def test_ambiguous_points_require_geographic_corroboration(self):
        index = AddressPoints()
        key = address_key("42", "Example Avenue")
        point, other = (37.8, -122.3), (37.799, -122.3)
        index.candidates[key].update(("94601", frozenset({"oakland"}), p) for p in (point, other))
        self.assertIsNone(index.locate("42 Example Av", "Oakland", "94601", point))
        self.assertEqual(index.locate("42 Example Av", "Oakland", "94601", point, point), point)
        self.assertIsNone(index.locate("42 Example Av", "Palo Alto", "94301", point))


class StreetRangeTest(unittest.TestCase):
    def test_interpolation_follows_geometry_and_address_number_direction(self):
        line = [(-122.3, 37.8), (-122.3, 37.801), (-122.299, 37.801)]
        lat, lng = interpolate(line, .5)
        self.assertEqual(lng, -122.3)
        self.assertGreater(lat, 37.8)
        index = StreetRanges()
        index.ranges["example ave"] = [(100, 92, "94601", "E", line)]
        self.assertEqual(index.locate("98 Example Av", {"94601"}, (37.8, -122.3)),
                         tuple(round(value, 6) for value in interpolate(line, .25)))
        self.assertIsNone(index.locate("99 Example Av", {"94601"}, (37.8, -122.3)))
        self.assertIsNone(index.locate("98 Example Av", {"94301"}, (37.8, -122.3)))


if __name__ == "__main__":
    unittest.main()
