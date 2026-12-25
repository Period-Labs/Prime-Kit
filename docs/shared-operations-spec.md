---
pdm_version: "0.1"
id: prime-kit-shared-operations
name: Prime Kit Shared Operations
slug: prime-kit-shared-operations
type: specification.core
status: draft
created_at: 2026-12-25
updated_at: 2026-12-25
owners:
  - period-labs
relations:
  - type: related_to
    target: prime-kit-core
---

# Prime Kit Shared Operations

## Purpose

Define the operations that PHP, Python and JavaScript answer the same way. The intent below and the files in `cases/` are the definition; no implementation is.

## Scope

Two operations: empty, and settings. The published PHP package 0.1.0 does not contain them.

## Requirements

Every realization passes every shared case.

| Operation | PHP | Python | JavaScript |
|---|---|---|---|
| Is it empty | `Value::isEmpty($v)` | `is_empty(v)` | `isEmpty(v)` |
| Use a replacement when empty | `Value::whenEmpty($v, $r)` | `when_empty(v, r)` | `whenEmpty(v, r)` |
| Compose settings | `Settings::compose($defaults, ...$layers)` | `compose_settings(defaults, *layers)` | `composeSettings(defaults, ...layers)` |

### Empty

**Intent:** is there nothing here?

Null, an empty string, an empty list and empty settings are empty. Zero, `"0"`, false and a space are something. Cases: `cases/empty.json`.

To replace only null, use the language itself: `??` in PHP and JavaScript, `is None` in Python.

### Settings

**Intent:** overwrite the defaults only with the values that are written.

- Null means that nothing is written. To say "none", write a value that says so, such as `0` or `false`.
- Nested settings follow the same rule. A list is replaced as a whole.
- Writing a different kind of value, such as a number over nested settings, is an error that names the key. Replacing silently would lose the defaults, and the result would depend on how the layers are grouped.
- Grouping does not matter: composing a with b and then c equals composing a with the composition of b and c, as long as each key keeps its kind.
- The inputs are not modified. Nested values may be shared with the result.

Cases: `cases/settings.json`.

### Differences that a language makes unavoidable

- PHP cannot tell an empty list from empty settings. In every language, an empty one therefore takes the kind of the value it meets.
- PHP reads settings whose keys are exactly `0, 1, 2, ...` as a list, so they are replaced instead of merged. Avoid such keys.
- JavaScript also treats `undefined` as null. Dates, maps and class instances are single values.
- Python treats only `list` and `dict` as lists and settings. A tuple is a single value.

## Relation to the published classes

`ArgsResolver` and `Value::fallback` keep their behavior. They differ from these operations: `ArgsResolver` lets null overwrite and replaces a value of another kind; `Value::fallback` treats `"0"` and false as absent. New code should use the shared operations.
