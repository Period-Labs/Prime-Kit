import copy
import itertools
import json
import pathlib
import unittest

from prime_kit import compose_settings, fill_template, is_empty, when_empty

CASES = pathlib.Path(__file__).parents[2] / "cases"
EMPTY = json.loads((CASES / "empty.json").read_text("utf-8"))
SETTINGS = json.loads((CASES / "settings.json").read_text("utf-8"))
TEMPLATE = json.loads((CASES / "template.json").read_text("utf-8"))


def plain(value):
    """Types matter (0 is not False). PHP cannot tell [] from {}, so the shared cases do not either."""
    if isinstance(value, (list, dict)) and not value:
        return "nothing"
    if isinstance(value, dict):
        return {k: plain(v) for k, v in value.items()}
    if isinstance(value, list):
        return [plain(v) for v in value]
    return (type(value).__name__, value)


class SharedCases(unittest.TestCase):
    def test_empty(self):
        for case in EMPTY["cases"]:
            with self.subTest(case["value"]):
                self.assertIs(is_empty(case["value"]), case["empty"])
                self.assertEqual(when_empty(case["value"], "other"), "other" if case["empty"] else case["value"])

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
                if case["key"]:
                    self.assertIn(f'"{case["key"]}"', str(caught.exception))

    def test_grouping_does_not_matter(self):
        for a, b, c in itertools.product(SETTINGS["grouping"]["settings"], repeat=3):
            left = compose_settings(compose_settings(a, b), c)
            self.assertEqual(plain(left), plain(compose_settings(a, compose_settings(b, c))))

    def test_template(self):
        for case in TEMPLATE["cases"]:
            with self.subTest(case["name"]):
                self.assertEqual(fill_template(case["text"], case["values"]), case["result"])

    def test_template_errors(self):
        for case in TEMPLATE["errors"]:
            with self.subTest(case["name"]):
                with self.assertRaises(TypeError) as caught:
                    fill_template(case["text"], case["values"])
                self.assertIn(f'"{case["key"]}"', str(caught.exception))

    def test_template_refuses_numbers_that_are_not_finite(self):
        for value in (float("nan"), float("inf")):
            with self.assertRaises(TypeError):
                fill_template("{{n}}", {"n": value})


if __name__ == "__main__":
    unittest.main()
