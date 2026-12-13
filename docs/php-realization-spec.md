---
pdm_version: "0.1"
id: prime-kit-php-realization
name: Prime Kit PHP Realization
slug: prime-kit-php-realization
type: specification.core
status: draft
created_at: 2026-12-13
updated_at: 2026-12-13
owners:
  - period-labs
relations:
  - type: implements
    target: prime-kit-core
---

# PHP realization — candidate contracts

## Purpose

Expose the first candidate operations as an independent Composer library without WordPress dependencies. This draft records observed PHP semantics, not a language-independent guarantee or stable release.

## Scope

PHP 8.1+; five candidate classes. Provenance: [WP-Kit extraction PR #12](https://github.com/Period-Labs/WP-Kit/pull/12), revision `5c91f9eedab44f85cbd158c7d59efe24e0d1dfaf`, directory `packages/custom-utility-php`. Source and existing tests are retained with namespace changes. License and independent acceptance remain pending; no tagged release.

## Requirements

- ArgsResolver: recursively merges associative arrays; replaces lists/scalars; shallow mode follows PHP array_merge. Unknown modes fall back to deep. Empty arrays are lists.
- ArrayUtil: lookup preserves explicit null; flatten recursively traverses values and discards keys; cyclic inputs unsupported. PHP key coercion and list semantics apply. Empty-values check uses PHP empty(). makeAssociative maps requested keys to corresponding values or null.
- Value: fallback uses PHP empty() except integer zero is preserved by default. Do not use to distinguish domain states, explicit null, false or zero-like strings.
- ImageUtil: orientation and reduced aspect ratio require positive dimensions; ratio and padding helpers have their own existing guards. Integer limits require review.
- TemplateFormatter: simple plain-text substitution; missing/null/array/object become empty, dots are literal key characters, output is trimmed. No escaping or HTML safety guarantee.

Use native operations when sufficient. Candidate behavior is not a cross-language normative contract until independently reviewed. See the test plan for acceptance.
