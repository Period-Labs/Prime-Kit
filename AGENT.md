# Prime Kit — Agent instructions

Codes revision: `f4268a9115b688b56bf920633f32063e76f2f280` (Period-Inc/Codes).
PDM revision: `fad407e4cb87c2c3ed517ca0e19532556ff68981` (Period-Labs/Project-Documentation-Model).

This is a locally available, revision-pinned projection of applicable Codes norms plus project-specific instructions. The canonical Codes specification governs cross-project norms; the project specification governs Prime Kit behavior. This file is a compatibility surface, not an independent normative source.

## Applicable Codes projection

- Prefer standard, established solutions and justify deviations (Orthodoxy). Preserve source authority, traceability, local changes and reconstructability (Legibility).
- Correctness, safety and compliance take precedence. Record bounded exceptions and rationale; do not silently override norms.
- Prefer recognizable, tested capabilities over repeated incidental logic. Use native or established libraries when sufficient; no gratuitous wrapping or speculative abstraction. Keep domain policy and platform integration separate.
- Review changes for bugs, security, data loss and compatibility before stylistic preferences. Use small, reviewable branches and PRs; verify applicable CI before merge.
- Preserve durable results: commit/push, reconcile canonical backlog, regenerate defined projections and verify authoritative state before reporting completion.
- PDM governs project documentation: stable IDs, registered types, lifecycle, relations, revision-aware updates, English canonical documents, and non-authoritative translation companions. Preserve unresolved information explicitly; never invent registered types.

## Project-specific instructions

1. Read [specification](docs/prime-kit-spec.md), [test plan](docs/prime-kit-test-plan.md) and [backlog](docs/prime-kit-backlog.md) before implementation; check the revisions and applicability.
2. Start with existing reviewed utility code. PHP is one realization. Record provenance and license; never copy unrelated private material into this public repository.
3. Define semantics and observable tests before recommending a capability. Preserve missing/null/empty distinctions, error semantics and security boundaries. Prefer idiomatic realizations.
4. Do not introduce dependencies or wrappers without demonstrated benefit, or languages other than PHP, Python and JavaScript without an Owner decision.
5. Do not claim release readiness, cross-language conformance or consumer adoption without verification. Do not migrate existing consumers silently.
6. Keep public documentation free of credentials, private customer data, operational secrets and internal-only records. License and release require explicit review.
7. Reconcile PDM backlog and document changes, record evidence separately, and leave a reviewable Git history.

References: [Codes core specification](https://github.com/Period-Inc/Codes/blob/f4268a9115b688b56bf920633f32063e76f2f280/docs/codes-core-spec.md), [PDM document model](https://github.com/Period-Labs/Project-Documentation-Model/blob/fad407e4cb87c2c3ed517ca0e19532556ff68981/spec/core/document-model.md).
