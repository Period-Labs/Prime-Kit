"""Shared operations: see docs/shared-operations-spec.md and cases/."""

from typing import Any

__all__ = ["compose_settings", "is_empty", "when_empty"]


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
        result = _write(result, dict(layer), None)
    return result


def _write(base: dict, layer: dict, path: Any, level: int = 1) -> dict:
    if level > 512:
        raise TypeError("Settings are nested more than 512 levels deep.")
    result = dict(base)
    for key, value in layer.items():
        if value is None:
            continue
        current = result.get(key)
        before, after, here = _kind(current), _kind(value), (path, key)

        if current is None:
            result[key] = _write({}, value, here, level + 1) if after == "settings" else value
        elif after == "nothing" and before != "value":
            if before == "list":
                result[key] = []
        elif after == "settings" and before in ("settings", "nothing"):
            result[key] = _write(dict(current), value, here, level + 1)
        elif before == after or (before, after) == ("nothing", "list"):
            result[key] = value
        else:
            raise TypeError(f'Cannot write a {after} over a {before} at "{_name(here)}".')
    return result


def _name(path: Any) -> str:
    # The path is linked and becomes text only for an error, so that long keys are not copied at every level.
    keys = []
    while path is not None:
        path, key = path
        keys.append(str(key))
    return ".".join(reversed(keys))


def _kind(value: Any) -> str:
    # An empty list and empty settings are both "nothing": it takes the kind of the value it meets.
    if not isinstance(value, (list, dict)):
        return "value"
    if not value:
        return "nothing"
    return "list" if isinstance(value, list) else "settings"
