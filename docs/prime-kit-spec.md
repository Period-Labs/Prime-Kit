---
pdm_version: "0.1"
id: prime-kit-core
name: Prime Kit Specification
slug: prime-kit-core
type: specification.core
status: active
created_at: 2026-12-13
updated_at: 2026-12-25
owners:
  - period-labs
relations:
  - type: related_to
    target: prime-kit-identity-decision
---

# Prime Kit Specification

## Purpose

Software should describe what it intends to accomplish, not repeatedly spell out incidental implementation mechanics. A well-chosen vocabulary of operations makes code easier to compose, review, maintain and generate. Existing accumulated implementations are valuable empirical knowledge, not a reason to reproduce them uncritically.

Prime Kit makes this knowledge reusable across projects and languages. Success is reduced total complexity and greater clarity, not simply fewer lines of source.

## Scope

Reusable, broadly applicable software operations, each defined by its intent and by shared cases, with realizations in PHP, Python and JavaScript. No language is the original; PHP is the only one published so far. Integration with a framework and project or domain rules belong to consumers or adapters.

Prime Kit is a Kit, not a Core. Nothing disagrees when a project does not use it, so using it is always optional. Where independent parties must reach the same result, that agreement belongs in a Core.

Non-goals: replacing standard libraries, prescribing one runtime, languages beyond the three above without an Owner decision, hiding platform differences, or forcing existing consumers to rewrite working code.

## Requirements

The requirements below govern every Prime Kit capability, realization and release. They cover the model, the selection of capabilities, their evolution, and the release and public surface.

### Model

- **Capability:** a named operation with one intent.
- **Intent:** what the operation is for, stated precisely enough that every language gives the same result. When results differ, suspect the intent first. Zero is a value in every language; an operation that treats it as absent has an unclear intent, not a language difference.
- **Shared cases:** language-neutral inputs and expected results. Together with the intent they define the capability. They do not exist yet for the published PHP classes.
- **Contract:** the documented meaning, input/output, preconditions, distinctions between missing/null/empty values, errors, side effects, environmental assumptions and applicable standards.
- **Realization:** a native language operation, an established library, or a Prime Kit implementation.
- **Conformance:** shared semantic cases and language-local tests, with explicit limitations and observable evidence.
- **Consumer:** chooses the capability and a compatible realization; application policy remains local.

Contracts define semantics, not uniform syntax. An implementation can differ idiomatically without changing the supported contract. Only a difference that a language makes unavoidable is recorded per language. For example, a PHP array cannot tell an empty list from an empty map.

### Selection

Use established standards and native operations where sufficient. Introduce a custom implementation only when it provides a meaningful semantic, compositional or practical advantage. Evaluate correctness and safety first, then Orthodoxy and Legibility. Avoid unnecessary wrappers, premature abstraction and dependency expansion. Repeated patterns and existing implementations are evidence, not automatic adoption.

The first operations to be shared by the three languages are: use a replacement when a value is empty, compose settings, and fill a text template.

### Evolution

Review existing utilities individually. Document source provenance, licensing, contract and test evidence before accepting a capability. Begin with pure or bounded operations; treat networking, encoding, escaping, filesystem and other trust boundaries with explicit failure and security semantics. Write each realization by hand in its language; a common engine or code generation is not justified at the present size. Do not claim conformance or compatibility without evidence.

Prime Kit owns its project contracts and realizations. Codes owns cross-project norms. PDM governs documentation identity, type, lifecycle and relations. Changes to shared norms follow Codes' adoption procedure rather than being declared locally.

### Release and public surface

Maintainers control changes; public visibility is not a grant of license. Before publishing a package, establish its license, review source rights and sensitive material, verify applicable checks, document installation/support and pin the release revision. No public API is currently declared stable.
