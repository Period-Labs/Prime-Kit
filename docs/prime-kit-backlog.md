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
    title: Settle what fallback treats as absent, and how templates treat booleans, whole decimals and placeholder names
```

## Promotion Rules

Promote only to a bounded plan when prerequisites and acceptance criteria are explicit. Preserve stable item IDs and structured relations; reconcile verified completion in this collection. Do not treat a pull request or session-local result as completion.
