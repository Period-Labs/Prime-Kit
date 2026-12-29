---
pdm_version: "0.1"
id: prime-kit-backlog
name: Prime Kit Backlog
slug: prime-kit-backlog
type: planning.backlog
status: active
created_at: 2026-12-13
updated_at: 2026-12-25
owners:
  - period-labs
relations: 
  - type: related_to
    target: prime-kit-core
---

# Prime Kit Backlog

## Purpose

Maintain the canonical collection of pending development work. Items record intent; release claims require separate evidence.

## Items

```yaml
items:
  - item_id: extract-php
    status: completed
    title: Extract and independently review the first PHP realization
  - item_id: define-contracts
    status: accepted
    title: Establish contracts and shared conformance fixtures for initial capabilities
  - item_id: release-php
    status: completed
    title: Confirm licensing and publish a verified initial PHP package
  - item_id: pilot-consumer
    status: accepted
    title: Verify use in a non-WordPress consumer
  - item_id: wp-kit-compatibility
    status: accepted
    title: Plan and test WP-Kit compatibility migration
  - item_id: inventory-remaining
    status: accepted
    title: Classify remaining existing utility capabilities
  - item_id: additional-realizations
    status: accepted
    title: Add Python and JavaScript realizations of the shared operations
  - item_id: clarify-intent
    status: candidate
    title: Settle how templates treat booleans, whole decimals and placeholder names
  - item_id: audit-shared-operations
    title: Independently audit the shared operations before the PHP release 0.2.0
    status: completed
    evidence: >-
      REVISE at b93c6bc and at c47ec31, then ACCEPT at 20887847c0b3855be7c5bbe1872522d5b004aa7a:
      https://github.com/Period-Labs/Prime-Kit/pull/17#issuecomment-8183839972
    work_order: true
    objective: >-
      Decide whether the empty check and settings composition, added at commit
      b93c6bc44c1af4a16e643eaf56f02c5812f2fdcc, are fit to be published as PHP 0.2.0.
    instruction: >-
      The auditor must not be the author of that change. Read and verify only: do not
      change code, merge, tag or publish. Audit exactly that commit. The definition is
      docs/shared-operations-spec.md and cases/ at that commit, not the implementations.
      The Owner has decided that a string of spaces is not empty, that null in settings
      means not written, that writing a different kind of value is an error, and the
      names of the operations. Report a contradiction or danger in these, but do not
      change them. Treat the limits listed in the specification as claims to verify.
    acceptance:
      - Every statement in the specification is matched to a shared case, or the gap is reported
      - Inputs outside the shared cases are tried in PHP, Python and JavaScript, and any difference is either listed in the specification as unavoidable or reported
      - Untrusted settings, deep nesting and large inputs are tried, including keys that could reach a JavaScript prototype, and the inputs are shown not to be modified
      - The public API and behavior of the five classes in v0.1.0 are shown to be unchanged
      - Any operation that a language already provides is reported
      - The absence of third-party code is confirmed, or the finding is reported
      - Implementations are broken on purpose, and the shared cases are shown to detect it or the gap is reported
      - The result is ACCEPT, REVISE or BLOCK, with the language versions used, steps to reproduce each finding, and what could not be checked
```

## Promotion Rules

Promote only to a bounded plan when prerequisites and acceptance criteria are explicit. Preserve stable item IDs and structured relations; reconcile verified completion in this collection. Do not treat a pull request or session-local result as completion.
