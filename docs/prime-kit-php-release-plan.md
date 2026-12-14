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
- Runtime: PHP 8.1 or later (CI covers 8.1 through 8.5), with no runtime package dependencies. The only development dependency is `phpunit/phpunit` ^10.5.
- Version candidate: `0.1.0`. A pre-1.0 version is proposed because the contracts are candidate PHP semantics, not a cross-language guarantee. The Owner confirms the version.
- Out of scope: other language realizations, cross-language conformance claims, Packagist publication (unless separately authorized), consumer migration, and WP-Kit main changes.

Provenance, verified on 2026-12-14 by the Executor:

- The source in PR #1 @ `3395cc3fc11915dfec7b83d4aae9f4d24152d72d` (`src/*.php` and `tests/*Test.php`) is identical, apart from the namespace, to WP-Kit main @ `3cf16fa` `src/Support/*` and `tests/Support/*`.
- The spec cites WP-Kit PR #12 @ `5c91f9e` as its source.
- License: MIT, prepared in PR #3 @ `18c3c07` as a delta onto PR #1. The Owner allowed open source on 2026-12-14 and the Planner selected MIT. WP-Kit and other repositories keep their own licensing.
- Authorship of the extracted files, from `git log --follow` on WP-Kit main: in-organization accounts only (`omi` with the corporate domain, `Omi` from a local machine, and `hannagogo` for one `ArgsResolver` commit on 2026-05-01). `LICENSE` at `18c3c07` reads `Period Inc.`, inferred from the organization slug and the e-mail domain. The Planner has proposed `Period., Inc.`, the GitHub organization display name (Codes#8, 2026-12-14). Neither spelling is a verified legal name. The Owner must confirm it before merge or tag, and a change is a one-line `LICENSE` edit on a new pinned SHA.

## Sequence

1. **Independent audit.** Evaluator B audits PR #1 @ `3395cc3` and both Core pilots and records ACCEPT, REVISE or BLOCK with evidence. The Executor does not move the audited head during the audit.
2. **Rework.** If the verdict is REVISE, the Executor adds commits to PR #1 that address only the findings. B re-verifies the new head.
3. **License.** The Owner allowed open source on 2026-12-14 and the Planner selected MIT. The Executor prepared `LICENSE`, the composer SPDX field and the aligned documentation in PR #3. The Owner still has to confirm the copyright holder's legal name. B reviews the final head, including the license.
4. **Strict gate.** The release-blocking `release-gate` CI job (`composer validate --strict` plus a `LICENSE` check, run on tag push) was added at `4a7a388`. It must pass once G2 is resolved.
5. **Documentation reconciliation.** Promote or retain the `docs/php-realization-spec.md` status according to the audit outcome. Record evidence in the PR or release notes rather than in normative documents. Update the backlog.
6. **Merge.** The Owner or an authorized reviewer merges PR #1. CI must pass on PHP 8.1–8.5 at the merge commit.
7. **Tag and release.** The `release-gate` job only detects a problem after a tag already exists. So first dispatch `release-gate` (`workflow_dispatch`) on the merged main commit and require a green run, and confirm G6 again. Only then create the annotated tag `v0.1.0` on that same commit, with a GitHub Release whose notes include the evidence links. This step requires explicit Owner authorization to publish.
8. **Adoption follow-up.** Re-pin the Terminology-Core and Calendar-Core pilots from the commit SHA to the tag and re-run their CI. Then update the Codes revision-pinned projection. WP-Kit adapter work follows the [WP-Kit compatibility plan](wp-kit-compatibility-plan.md).

### Integration packet (prepared 2026-12-14; execution requires an explicit Owner GO)

Every step below needs the Owner's integration or release GO first. The Executor prepares but does not merge, tag or publish.

1. **Confirm the holder name.** The Owner confirms the copyright holder's legal name. If it differs from `LICENSE` at `18c3c07`, the Executor makes a one-line `LICENSE` commit on PR #1, then B re-checks that SHA and CI is re-run.
2. **Merge PR #1** at its exact B-accepted head (`18c3c07`, or the SHA from step 1). Use **"Create a merge commit"**, which keeps the reviewed commits and SHAs in history; do not squash or rebase. First mark the PR ready for review. Merging PR #1 first means main gains the workflow, the realization and the core-spec PDM fix before any plan that refers to them.
3. **Merge PR #2** at `e835fbc` (or a B-accepted fast-forward), also with a merge commit. This has been simulated (both merges from `3a4b50e`):
   - The merges are conflict-free in either order, and both orders give the same tree, `fafe035`.
   - On that tree, all six PDM documents are valid, `composer validate --strict` passes, the `LICENSE` file is present, and PHP 8.1–8.5 each pass 13 smoke checks and 104 tests / 138 assertions, with example md5 `46a1c740`.
4. **Check CI on main.** The push CI on the final merge commit must be green on PHP 8.1–8.5. Record its run ID under G4.
5. **Run the pre-tag gate on that same commit**, without tagging yet:
   - Run `gh workflow run php.yml --ref main` and require `test (8.1–8.5)` and `release-gate` to be green on the merge commit.
   - Re-check G6: `repo.packagist.org/p2/period/prime-kit.json` should still return 404 (or be owned by Period), and nothing unexpected should have been published under the `period` vendor.
   - Re-check G8 on the release tree.
   - Confirm that the reviewed SHAs are ancestors of the release commit: `git merge-base --is-ancestor`.
6. **Tag and release** (only with release GO):
   - Create `git tag -a v0.1.0 <merge-commit> -m "Prime Kit PHP 0.1.0"`, push the tag, and require the tag-triggered `release-gate` to be green.
   - Create a GitHub Release whose notes list: the candidate contracts with a "pre-1.0, not cross-language" disclaimer, PHP 8.1+, MIT, provenance (WP-Kit `src/Support`), the B verdicts, and the CI run IDs.
   - Packagist submission is separate and requires its own authorization.
7. **After the tag.** These follow-ups need no further release decision:
   - Reconcile the backlog: `extract-php` and `release-php` become `completed`, with evidence links.
   - Set `php-realization-spec.md` to `active`.
   - Update the G4 and G7 rows of this plan.
   - Report the tag SHA on Period-Inc/Codes#8 so that the Codes revision-pinned projection can be updated.
   - Re-pin the Core pilots and continue the [pilot-consumer plan](prime-kit-pilot-consumer-plan.md).
   - Continue the WP-Kit adapter work per the [compatibility plan](wp-kit-compatibility-plan.md). Its bootstrap smoke check stays dependent on [WP-Kit#13](https://github.com/Period-Labs/WP-Kit/issues/13), which WP-Kit's Actor owns. Neither the merge nor the tag of Prime Kit depends on #13.

Rollback for steps 2–3: revert the merge commit(s) on main. Nothing is published before step 6.

## Gates

Every gate must be satisfied with recorded evidence before step 7.

| Gate | Evidence required | State 2026-12-14 |
|---|---|---|
| G1 Independent audit | B verdict ACCEPT, or REVISE resolved and re-verified, recorded on PR #1 | **Met for the implementation:** B ACCEPT on PR #1 @ `4a7a388` (R1–R6 closed) and on the MIT delta PR #3 @ `18c3c07`. Any later head needs a B re-check |
| G2 License | Owner decision; `LICENSE` file; composer `license`; copyright holder confirmed | Open source decided by the Owner, and MIT selected by the Planner. `LICENSE` and SPDX are in PR #3 @ `18c3c07`, which **B accepted**. **Open: Owner confirmation of the holder's legal name** |
| G3 Strict metadata | `composer validate --strict` and the `LICENSE` check pass in the CI `release-gate` job (tag or manual dispatch) | Job added at `4a7a388`. At `18c3c07`, local `composer validate --strict` returns rc=0 and every CI run uses `--strict`. `release-gate` cannot be dispatched until the workflow is on main |
| G4 Runtime matrix | CI success on PHP 8.1–8.5 at the release commit: smoke, PHPUnit, lint and example | Met at the current PR #1 head `18c3c07` (run 49201205958, with `--strict`; 13 smoke checks and 104 tests / 138 assertions on each version). Met on the simulated merge tree `fafe035`. Re-run at the release commit |
| G5 Third-party assets | No bundled third-party code or assets; dev-only PHPUnit | Confirmed by B @ `3395cc3`; `src` unchanged at `4a7a388` |
| G6 Name collision | No conflicting `period/prime-kit` on Packagist and no confusing `Period\PrimeKit` namespace | Checked 2026-12-14: `period/prime-kit` is not registered (Packagist p2 returns 404), and the `period` vendor has no packages, so the vendor is not yet claimed. An unrelated vendor `prime-kit` (`prime-kit/boost-guidelines-skills`) exists: different vendor and namespace, so no package collision, but there is brand similarity. Packagist publication and claiming the vendor need separate authorization |
| G7 Pilot consumers | Non-WP consumer CI green against the release ref; real adoption tracked separately | Install-level pilots: B accepted them as preview evidence (Terminology `4b4e3e3` 4/4, Calendar `a565d5e` 5/5); re-pin to the tag after the release. Real adoption (`pilot-consumer`) is **not a release blocker**; it is tracked in the [pilot-consumer plan](prime-kit-pilot-consumer-plan.md), and its target needs an Owner decision |
| G8 Public hygiene | No credentials, private data or internal-only records in the tree or history | B found none @ `3395cc3`; re-check at the release commit |
| G9 Documentation | PDM front matter valid; spec, backlog and README do not over-claim | All PR #1 documents validate locally with the PDM toolchain @ `fad407e` (the core-spec empty-Requirements failure is fixed at `4a7a388`). PDM is a private repository, so the public CI cannot run it; the evidence is local |

### Contract decisions pending (Owner)

On 2026-12-14 the Owner authorized none of the behavior-changing candidates below. They stay open.

R1–R5 were resolved by documenting and testing the existing behavior, with no behavior change. These optional contract changes stay open and would each need a WP-Kit compatibility note:

- `ArgsResolver`: throw on an unknown mode, instead of silently running deep mode.
- `ImageUtil::ratio` and `paddingTopPercent`: reject negative dimensions. The current results are pinned but are not an accepted contract.
- `TemplateFormatter`: add Unicode placeholder keys (the `u` flag).

Non-blocking items B raised, not changed:

- The unreachable `array_is_list` fallback, kept for parity with WP-Kit.
- Actions pinned by tag rather than by SHA.
- The quadratic `flatten`.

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
