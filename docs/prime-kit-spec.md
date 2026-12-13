---
pdm_version: "0.1"
id: prime-kit-core
name: Prime Kit Core Specification
slug: prime-kit-core
type: specification.core
status: active
created_at: 2026-12-13
updated_at: 2026-12-14
owners:
  - period-labs
relations: []
---

# Prime Kit Core Specification

## Purpose

Software should describe what it intends to accomplish, not repeatedly spell out incidental implementation mechanics. A well-chosen vocabulary of operations makes code easier to compose, review, maintain and generate. Existing accumulated implementations are valuable empirical knowledge, not a reason to reproduce them uncritically.

Prime Kit makes this knowledge reusable across projects and languages. Success is reduced total complexity and greater clarity, not simply fewer lines of source.

## Scope

Language-independent contracts for reusable, broadly applicable software operations; verified realizations in programming languages; shared conformance cases where behavior is portable. PHP is the initial realization. WordPress integration and project/domain rules belong to consumers or adapters, not the portable core.

Non-goals: replacing standard libraries, prescribing one runtime, implementing all languages speculatively, hiding platform differences, or forcing existing consumers to rewrite working code.

## Requirements

The requirements below govern every Prime Kit capability, realization and release. They cover the model, the selection of capabilities, their evolution, and the release and public surface.

### Model

- **Capability:** a named operation with recognizable intent.
- **Contract:** language-independent meaning, input/output, preconditions, distinctions between missing/null/empty values, errors, side effects, environmental assumptions and applicable standards.
- **Realization:** a native language operation, an established library, or a Prime Kit implementation.
- **Conformance:** shared semantic cases and language-local tests, with explicit limitations and observable evidence.
- **Consumer:** chooses the capability and a compatible realization; application policy remains local.

Contracts define semantics, not uniform syntax. An implementation can differ idiomatically without changing the supported contract. A language-specific behavior that cannot be made portable is explicitly bounded rather than silently promoted.

### Selection

Use established standards and native operations where sufficient. Introduce a custom implementation only when it provides a meaningful semantic, compositional or practical advantage. Evaluate correctness and safety first, then Orthodoxy and Legibility. Avoid unnecessary wrappers, premature abstraction and dependency expansion. Repeated patterns and existing implementations are evidence, not automatic adoption.

### Evolution

Review existing utilities individually. Document source provenance, licensing, contract and test evidence before accepting a capability. Begin with pure or bounded operations; treat networking, encoding, escaping, filesystem and other trust boundaries with explicit failure and security semantics. Add other languages only on demonstrated demand. Do not claim conformance or compatibility without evidence.

Prime Kit owns its project contracts and realizations. Codes owns cross-project norms. PDM governs documentation identity, type, lifecycle and relations. Changes to shared norms follow Codes' adoption procedure rather than being declared locally.

### Release and public surface

Maintainers control changes; public visibility is not a grant of license. Before publishing a package, establish its license, review source rights and sensitive material, verify applicable checks, document installation/support and pin the release revision. No public API is currently declared stable.
