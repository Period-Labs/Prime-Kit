---
pdm_version: "0.1"
id: prime-kit-php-release-plan
name: Prime Kit PHP Initial Release Plan
slug: prime-kit-php-release-plan
type: planning.release-plan
status: draft
created_at: 2026-12-14
updated_at: 2026-12-14
owners:
  - period-labs
relations:
  - type: related_to
    target: prime-kit-core
  - type: related_to
    target: prime-kit-backlog
---

# Prime Kit PHP Initial Release Plan

Draft prepared by the Executor. It is a plan, not a release claim, and it grants no approval. Backlog items `extract-php`, `define-contracts` and `release-php` remain `accepted` until this plan's completion criteria are verified.

## Release Scope

- Package `period/prime-kit` and namespace `Period\PrimeKit`. Both names are candidates from Period-Inc/Codes#8, and a name-collision check is still required (see Gates).
- Contents: the five candidate classes from PR #1 (`ArgsResolver`, `ArrayUtil`, `Value`, `ImageUtil`, `TemplateFormatter`), their tests, the runnable example and `docs/php-realization-spec.md`.
- Runtime: PHP 8.1 or later, with no runtime package dependencies. The only development dependency is `phpunit/phpunit` ^10.5.
- Version candidate: `0.1.0`. A pre-1.0 version is proposed because the contracts are candidate PHP semantics, not a cross-language guarantee. The Owner confirms the version.
- Out of scope: other language realizations, cross-language conformance claims, Packagist publication (unless separately authorized), consumer migration, and WP-Kit main changes.

Provenance, verified on 2026-12-14 by the Executor:

- The source in PR #1 @ `3395cc3fc11915dfec7b83d4aae9f4d24152d72d` (`src/*.php` and `tests/*Test.php`) is identical, apart from the namespace, to WP-Kit main @ `3cf16fa` `src/Support/*` and `tests/Support/*`.
- The spec cites WP-Kit PR #12 @ `5c91f9e` as its source.
- Neither repository currently declares a license.

## Sequence

1. **Independent audit.** Evaluator B audits PR #1 @ `3395cc3` and both Core pilots and records ACCEPT, REVISE or BLOCK with evidence. The Executor does not move the audited head during the audit.
2. **Rework.** If the verdict is REVISE, the Executor adds commits to PR #1 that address only the findings. B re-verifies the new head.
3. **License decision.** The Owner decides the license; the Executor does not choose one. After the decision, the Executor adds `LICENSE`, the composer `license` field and provenance and copyright notices, then confirms with the WP-Kit rights holder that relicensing the extracted code is permitted.
4. **Strict gate.** Add a release-blocking `composer validate --strict` step to CI. It replaces the current preview-only `composer validate`.
5. **Documentation reconciliation.** Promote or retain the `docs/php-realization-spec.md` status according to the audit outcome. Record evidence in the PR or release notes rather than in normative documents. Update the backlog.
6. **Merge.** The Owner or an authorized reviewer merges PR #1. CI must pass on PHP 8.1, 8.3 and 8.4 at the merge commit.
7. **Tag and release.** Create the annotated tag `v0.1.0` on the merged main commit, with a GitHub Release whose notes include the evidence links. This step requires explicit Owner authorization to publish.
8. **Adoption follow-up.** Re-pin the Terminology-Core and Calendar-Core pilots from the commit SHA to the tag and re-run their CI. Then update the Codes revision-pinned projection. WP-Kit adapter work follows the [WP-Kit compatibility plan](wp-kit-compatibility-plan.md).

## Gates

Every gate must be satisfied with recorded evidence before step 7.

| Gate | Evidence required | State 2026-12-14 |
|---|---|---|
| G1 Independent audit | B verdict ACCEPT, or REVISE resolved and re-verified, recorded on PR #1 | Pending (B auditing) |
| G2 License | Owner decision; `LICENSE` file; composer `license`; WP-Kit relicensing permission | Pending (Owner) |
| G3 Strict metadata | `composer validate --strict` passes in CI | Fails until G2 (no license) |
| G4 Runtime matrix | CI success on PHP 8.1, 8.3 and 8.4 at the release commit: smoke, PHPUnit, lint and example | Met at `3395cc3`; re-run required at the release commit |
| G5 Third-party assets | No bundled third-party code or assets; dependencies limited to dev-only PHPUnit | Executor observation: no third-party files in PR #1; B to confirm |
| G6 Name collision | No conflicting `period/prime-kit` on Packagist and no confusing `Period\PrimeKit` namespace | Not yet checked |
| G7 Pilot consumers | Non-WP consumer CI green against the release ref | Green against `19e882e` (draft pilots); re-run against the tag |
| G8 Public hygiene | No credentials, private data or internal-only records in the tree or history | To check at the release commit |
| G9 Documentation | PDM front matter valid; spec, backlog and README do not over-claim | To check at the release commit |

### Contract observations (Executor, for audit consideration)

The Executor observed these behaviors on a copy of `3395cc3` without changing the PR. All of them are unchanged from WP-Kit. Whether each one is a documentation fix, a contract change or accepted as-is is decided after B's audit. Behavior changes would break WP-Kit compatibility and therefore need explicit approval.

1. **TemplateFormatter placeholder keys.** The pattern `[\w.]+` has no `u` flag, so a non-ASCII key such as `{{ 名前 }}` is not matched and stays in the output as literal text, rather than becoming empty like other missing keys. The spec does not state this.
2. **TemplateFormatter objects.** A `Stringable` object becomes `''`, and `false` becomes `''` while `true` becomes `'1'`. Objects are documented; the boolean results are not.
3. **ArrayUtil::makeAssociative.** Values are looked up by requested key, not by position. For example, `makeAssociative(['a','b'], ['A','B'])` returns `['a'=>null,'b'=>null]`, and a numeric-string key `'1'` matches integer key `1`. The spec wording "corresponding values" is ambiguous.
4. **ImageUtil::ratio and paddingTopPercent.** These functions guard only the divisor. A negative numerator produces a negative result, for example `ratio(-16, 9)` is about `-1.78`. The spec says only "own existing guards".
5. **Value::fallback.** Only integer `0` is preserved. `0.0`, `'0'`, `false` and `[]` all fall back. This is documented and listed here for completeness.
6. **ArgsResolver.** Shallow mode renumbers integer keys (`array_merge`), and deep mode replaces a map with `[]` because an empty array counts as a list. Mode matching is case-sensitive, and an unknown mode such as `'Shallow'` silently becomes deep. Shallow renumbering and empty-array handling are documented. The case-sensitivity and silent fallback should be stated explicitly.
7. **Finality.** `TemplateFormatter` is non-final while the other four classes are `final`. WP-Kit relies on this, because `WordPress\TemplateFormatter` extends it. The difference should be recorded as intentional.

## Rollback

- Before tagging, revert or close the PR. Nothing is published.
- After tagging, published tags are never moved or deleted. A defect is fixed in a new patch release (`0.1.1`). The faulty release is marked as withdrawn in its GitHub Release notes, with the reason given.
- Consumers pin an exact version. A consumer rolls back by re-pinning to the previous version or commit. The pilots keep their pre-adoption implementation until their own Owner-approved merge.
- If the license decision is reversed before publication, release is halted at G2.

## Completion

The release is complete when all of the following hold:

- Gates G1–G9 are satisfied with evidence links on PR #1 or the GitHub Release.
- `v0.1.0` exists on a main commit with CI green.
- Both pilots pass against the tag.
- The backlog marks `extract-php` and `release-php` as completed, with evidence references.
- Period-Inc/Codes#8 is updated with the release SHA and evidence.

`define-contracts` remains open until shared conformance fixtures exist.
