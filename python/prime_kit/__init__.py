"""Shared operations: see docs/shared-operations-spec.md and cases/."""

import math
import re
from typing import Any

__all__ = ["compose_settings", "fill_template", "is_empty", "when_empty"]


def is_empty(value: Any) -> bool:
    """Is there nothing here? Zero, false and a space are something."""
    return value is None or (isinstance(value, (str, list, dict)) and len(value) == 0)


def when_empty(value: Any, replacement: Any) -> Any:
    """Use the replacement when there is nothing here."""
    return replacement if is_empty(value) else value


def compose_settings(defaults: dict, *layers: dict) -> dict:
    """Overwrite the defaults only with the values that are written. Later layers win."""
    for settings in (defaults, *layers):
        if not isinstance(settings, dict) and settings != []:
            raise TypeError("Settings must have named keys, but something else was given.")
    result = dict(defaults)
    for layer in layers:
        result = _write(result, dict(layer), "")
    return result


def _write(base: dict, layer: dict, path: str) -> dict:
    result = dict(base)
    for key, value in layer.items():
        if value is None:
            continue
        current = result.get(key)
        before, after, here = _kind(current), _kind(value), f"{path}{key}"

        if current is None:
            result[key] = _write({}, value, here + ".") if after == "settings" else value
        elif before == "settings" and after == "nothing":
            continue
        elif after == "settings" and before in ("settings", "nothing"):
            result[key] = _write(dict(current), value, here + ".")
        elif before == after or (before, after) in (("nothing", "list"), ("list", "nothing")):
            result[key] = value
        else:
            raise TypeError(f'Cannot write a {after} over a {before} at "{here}".')
    return result


def _kind(value: Any) -> str:
    # Empty lists and empty settings are both "nothing", so that every language agrees.
    if not isinstance(value, (list, dict)):
        return "value"
    if not value:
        return "nothing"
    return "list" if isinstance(value, list) else "settings"


def fill_template(text: str, values: dict) -> str:
    """Fill each {{name}} in the text with the given value. Change nothing else, and do not escape HTML."""

    def fill(hole: re.Match) -> str:
        name = hole[1].strip(" \t\r\n")
        value = values.get(name)
        if value is None:
            raise TypeError(f'No value for "{name}".')
        if isinstance(value, str):
            return value
        if isinstance(value, int) and not isinstance(value, bool):
            return str(value)
        if isinstance(value, float) and math.isfinite(value):
            return _plain(repr(value))
        raise TypeError(f'The value for "{name}" must be text or a number.')

    return re.sub(r"\{\{([^{}]*)\}\}", fill, text)


def _plain(number: str) -> str:
    """Write a number without an exponent: "1e-07" becomes "0.0000001", and "1.0" becomes "1"."""
    sign, whole, fraction, exponent = re.fullmatch(r"(-?)(\d+)(?:\.(\d+))?(?:e([+-]?\d+))?", number).groups()
    digits, point = whole + (fraction or ""), len(whole) + int(exponent or 0)
    if point <= 0:
        digits, point = "0" * (1 - point) + digits, 1
    digits = digits.ljust(point, "0")
    whole, fraction = digits[:point].lstrip("0") or "0", digits[point:].rstrip("0")
    result = f"{whole}.{fraction}" if fraction else whole
    return "0" if result == "0" else sign + result
