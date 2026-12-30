import copy
import itertools
import json
import pathlib
import tracemalloc
import unittest

from prime_kit import compose_settings, is_empty, when_empty

CASES = pathlib.Path(__file__).parents[2] / "cases"
EMPTY = json.loads((CASES / "empty.json").read_text("utf-8"))
SETTINGS = json.loads((CASES / "settings.json").read_text("utf-8"))


def plain(value):
    """Types matter: 0 is not False, and [] is not {}."""
    if isinstance(value, dict):
        return {k: plain(v) for k, v in value.items()}
    if isinstance(value, list):
        return [plain(v) for v in value]
    return (type(value).__name__, value)


def nest(levels, key="a"):
    settings = {"x": 1}
    for _ in range(levels - 1):
        settings = {key: settings}
    return settings


class SharedCases(unittest.TestCase):
    def test_empty(self):
        for case in EMPTY["cases"]:
            with self.subTest(case["value"]):
                self.assertIs(is_empty(case["value"]), case["empty"])
                other = object()
                self.assertIs(when_empty(case["value"], other), other if case["empty"] else case["value"])

    def test_settings(self):
        for case in SETTINGS["cases"]:
            with self.subTest(case["name"]):
                before = copy.deepcopy(case)
                self.assertEqual(plain(compose_settings(case["defaults"], *case["layers"])), plain(case["result"]))
                self.assertEqual(case, before, "the inputs are not modified")

    def test_errors(self):
        for case in SETTINGS["errors"]:
            with self.subTest(case["name"]):
                with self.assertRaises(TypeError) as caught:
                    compose_settings(case["defaults"], *case["layers"])
                self.assertIn(f'"{case["key"]}"' if case["key"] else "named keys", str(caught.exception))

    def test_grouping_does_not_matter(self):
        for a, b, c in itertools.product(SETTINGS["grouping"]["settings"], repeat=3):
            left = compose_settings(compose_settings(a, b), c)
            self.assertEqual(plain(left), plain(compose_settings(a, compose_settings(b, c))))

    def test_512_levels_are_read_and_one_more_is_an_error(self):
        self.assertEqual(compose_settings({}, nest(512)), nest(512))
        for defaults in ({}, nest(600)):
            with self.assertRaisesRegex(TypeError, "512"):
                compose_settings(defaults, nest(600))
        with self.assertRaisesRegex(TypeError, "512"):
            compose_settings({}, nest(513))

    def test_long_keys_do_not_multiply_memory(self):
        settings = nest(512, "k" * 1000)
        tracemalloc.start()
        try:
            self.assertEqual(compose_settings({}, settings), settings)
            self.assertLess(tracemalloc.get_traced_memory()[1], 16 * 1024 * 1024)
        finally:
            tracemalloc.stop()

    def test_python_only_a_tuple_is_a_single_value(self):
        self.assertFalse(is_empty(()))
        self.assertEqual(compose_settings({"a": 1}, {"a": (1, 2)}), {"a": (1, 2)})
        with self.assertRaises(TypeError):
            compose_settings({"a": [1]}, {"a": (1, 2)})


if __name__ == "__main__":
    unittest.main()
