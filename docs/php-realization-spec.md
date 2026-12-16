---
pdm_version: "0.1"
id: prime-kit-php-realization
name: Prime Kit PHP Realization
slug: prime-kit-php-realization
type: specification.core
status: active
created_at: 2026-12-13
updated_at: 2026-12-16
owners:
  - period-labs
relations:
  - type: implements
    target: prime-kit-core
---

# PHP realization — candidate contracts

## Purpose

Expose the first candidate operations as an independent Composer library without WordPress dependencies. This specification records observed PHP semantics for the pre-1.0 release `v0.1.0`, not a language-independent guarantee or a stable 1.0 contract.

## Scope

PHP 8.1+; five candidate classes. Provenance: [WP-Kit extraction PR #12](https://github.com/Period-Labs/WP-Kit/pull/12), revision `5c91f9eedab44f85cbd158c7d59efe24e0d1dfaf`, directory `packages/custom-utility-php`. Source and existing tests are retained with namespace changes. The extracted code is first-party: its authors are in-organization accounts (see the release plan), and no third-party code is included. It is licensed under MIT, following the Owner's open-source direction of 2026-12-14 with MIT selected by the Planner. The implementation was independently accepted and released as `v0.1.0` (`3045a7c`).

## Requirements

Requirements record the observed legacy behavior carried over from WP-Kit. Retained tests live in `tests/*Test.php` and contract boundary tests in `tests/Contract/`. No behavior differs from WP-Kit. A behavior change requires an explicit contract decision and a WP-Kit compatibility note.

### ArgsResolver

- `resolve($defaults, $args, $mode = 'deep')` returns a new array and never modifies its inputs.
- **Deep mode.** Override by key: integer keys are preserved and never renumbered, numeric-string keys match the equal integer key, and new keys are appended in argument order. A value is merged recursively only when both the default and the argument are non-empty, non-list arrays. Otherwise the argument value replaces the default. This holds for `null`, `false`, scalars, lists and `[]`, because an empty array counts as a list.
- **Shallow mode.** PHP `array_merge`: string keys are overridden, while integer keys (including numeric-string keys, which PHP stores as integers) are renumbered and appended, not overridden.
- **Mode matching.** Exact and case-sensitive. Any other value, such as `'Shallow'` or `''`, runs deep mode silently. Throwing on an unknown mode is a candidate contract change and is not adopted. It needs Owner approval because WP-Kit callers may rely on the fallback.

### ArrayUtil

- `get` returns the stored value whenever the key exists, including `null`, `false`, `0` and `''`. It returns the default only for an absent key. PHP key coercion applies: `'1'` matches `1`.
- `flatten` traverses depth-first, discards keys at every level and returns a list. Cyclic structures are unsupported.
- `isEmptyValues` applies PHP `empty()` to each value; an empty input returns `true`. In non-recursive mode, a nested non-empty array counts as a non-empty value. Recursive mode descends into arrays.
- `makeAssociative($keys, $values)` is a **by-key projection**, not a positional `array_combine`. For each requested key, in order, the result holds `$values[$key]` if present (explicit `null` preserved) and `null` otherwise. Duplicate requested keys collapse. PHP key coercion applies: `'1'` becomes `1`, and a fractional float key is truncated with an `E_DEPRECATED` notice. An array key throws `TypeError`. Callers should pass only `int|string` keys.
- `isList` and `isAssociative` follow `array_is_list`: `[]` is a list and not associative, and gapped or unordered integer keys are associative.

### Value

`fallback($value, $fallback, $considerZero = true)`:

- With `$considerZero`, only integer `0` is preserved.
- Every other `empty()` value returns `$fallback` unchanged: `0.0`, `-0.0`, `'0'`, `''`, `false`, `null` and `[]`.
- Non-empty values such as `' '`, `'0.0'` and `'false'` are returned as-is.
- Do not use it to distinguish domain states, explicit `null`, `false` or zero-like strings.

### ImageUtil

Each function has its own guard, and integers are exact up to `PHP_INT_MAX`.

- `orientation`: `'unknown'` unless both dimensions are positive.
- `aspectRatio`: `''` unless both dimensions are positive, including for `PHP_INT_MIN`. Otherwise it returns the ratio reduced by GCD, for example `1366×768` gives `683:384`.
- `ratio`: guards only the height (`<= 0` returns `0.0`).
- `paddingTopPercent`: guards only the width (`<= 0` returns `0.0`) and rounds to 4 decimals.
- With a negative other dimension, `ratio` and `paddingTopPercent` return the arithmetic (negative) result. That output is pinned for compatibility but is **not** an accepted contract. Callers should validate dimensions, or use `normalizeSize`, which clamps negative values to `0`.

### TemplateFormatter

Plain-text substitution of `{{ key }}`, with optional surrounding whitespace. **The output is not escaped and carries no HTML safety guarantee**: callers escape for their output context.

- Substituted values are never re-expanded, and `$` or `\` sequences in values are literal.
- Missing keys, `null`, arrays and objects (including `Stringable`) become `''`. `true` becomes `'1'` and `false` becomes `''`. Other scalars are cast with PHP `(string)`.
- Keys match `[A-Za-z0-9_.]+` (no Unicode flag). Dots are literal key characters, not paths. Integer keys are addressable.
- A placeholder containing other characters (non-ASCII, `-`, or empty) is not recognized and stays in the output verbatim.
- Only outer whitespace of the whole result is trimmed.
- The class is intentionally non-final, unlike the other four. It is the extension point that WP-Kit's `WordPress\TemplateFormatter` relies on for its compatibility adapter.

### Common

Use native operations when sufficient. Candidate behavior is not a cross-language normative contract until independently reviewed. See the test plan for acceptance.
