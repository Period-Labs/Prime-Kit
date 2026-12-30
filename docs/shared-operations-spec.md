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

Two operations: empty, and settings. PHP contains them since 0.2.0; the Python and JavaScript realizations are in the repository and not published.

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
- An empty list and empty settings are the same to these rules: an empty one takes the kind of the value it meets. PHP writes empty settings as `[]`, so settings that pass between languages need this.
- Settings themselves must have named keys. A list is an error, unless it is empty.
- Settings in a layer nested more than 512 levels deep are an error. The layer itself is level 1, and empty settings add no level. Every language then fails the same way, before its own limit.
- Memory grows with the size of the input, not with the length of the keys times the depth: the name of a key is put together only for an error.
- The inputs are not modified. Nested values may be shared with the result.

Cases: `cases/settings.json`.

### Differences that a language makes unavoidable

- PHP cannot tell an empty list from empty settings, so its result shows both as `[]`.
- PHP reads settings whose keys are exactly `0, 1, 2, ...` as a list, so the rules for a list apply: they replace a list instead of being an error, are an error over other settings instead of being merged, and are refused as a layer. Avoid such keys.
- JavaScript visits keys that look like whole numbers first. When several keys are wrong, its error can name a different one.
- JavaScript also treats `undefined` as null. Dates, maps and class instances are single values.
- In JavaScript the result can hold an ordinary key named `__proto__`, as the input did. Do not copy untrusted settings with `Object.assign`, which would turn that key into the prototype of the copy; `{...settings}` does not.
- Python treats only `list` and `dict` as lists and settings. A tuple is a single value.

## Relation to the published classes

`ArgsResolver` and `Value::fallback` keep their behavior. They differ from these operations: `ArgsResolver` lets null overwrite and replaces a value of another kind; `Value::fallback` treats `"0"` and false as absent. New code should use the shared operations.
