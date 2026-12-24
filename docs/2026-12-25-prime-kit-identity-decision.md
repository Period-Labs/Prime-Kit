---
pdm_version: "0.1"
id: prime-kit-identity-decision
name: Prime Kit Identity Decision
slug: prime-kit-identity-decision
type: architecture.decision
status: active
created_at: 2026-12-25
updated_at: 2026-12-25
owners:
  - period-labs
relations:
  - type: related_to
    target: prime-kit-core
---

# Prime Kit Identity Decision

Owner decision, 2026-12-25.

## Context

Prime Kit shares its shape with a Core: contracts, realizations and conformance. Its documents described it as language-independent contracts, while the only detailed specification was a record of what the PHP code already did. They also said that it started from WP-Kit, which is not the case.

## Decision

1. **Prime Kit is a Kit, not a Core.** The test is whether results disagree when one party does it differently. For Prime Kit they do not.
2. **It belongs to no language.** The intent and the shared cases are the definition. PHP, Python and JavaScript are three realizations of it. For these three, this replaces the earlier rule to add a language only on demonstrated demand.
3. **A precise intent gives the same result everywhere.** Differences are recorded per language only when the language makes them unavoidable.
4. **It is a general-purpose library by origin.** WP-Kit is one of its users.

In a trial on 2026-12-25, three operations were written naturally in the three languages and given the same 28 inputs. They agreed on 23. One of the five differences came from the language, because a PHP array cannot tell an empty list from an empty map. The other four came from an unclear intent. Writing the same operation in three languages is therefore also a check on the intent.

## Consequences

- The published PHP package 0.1.0 is unchanged. Bringing it into line with the shared cases may change behavior and needs its own decision.
- The specification keeps the identifier `prime-kit-core`, because identifiers are stable. It does not mean that Prime Kit is a Core.
- Operations that a language already provides are not repeated in that language.
