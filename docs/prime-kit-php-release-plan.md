---
pdm_version: "0.1"
id: prime-kit-php-release-plan
name: Prime Kit PHP Initial Release Plan
slug: prime-kit-php-release-plan
type: planning.release-plan
status: draft
created_at: 2026-12-14
updated_at: 2026-12-16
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
- Authorship of the extracted files, from `git log --follow` on WP-Kit main: in-organization accounts only (`omi` with the corporate domain, `Omi` from a local machine, and `hannagogo` for one `ArgsResolver` commit on 2026-05-01). `LICENSE` at `18c3c07` read `Period Inc.`. The Owner specified the holder spelling `Period., Inc.` (integration direction relayed on Codes#8, 2026-12-14 14:08 JST); the one-line `LICENSE` change is commit `3b97ed5` onto PR #1.

## Sequence

1. **Independent audit.** Evaluator B audits PR #1 @ `3395cc3` and both Core pilots and records ACCEPT, REVISE or BLOCK with evidence. The Executor does not move the audited head during the audit.
2. **Rework.** If the verdict is REVISE, the Executor adds commits to PR #1 that address only the findings. B re-verifies the new head.
3. **License.** The Owner allowed open source on 2026-12-14 and the Planner selected MIT. The Executor prepared `LICENSE`, the composer SPDX field and the aligned documentation in PR #3. The Owner specified the holder `Period., Inc.` (one-line `LICENSE` change `3b97ed5`). B reviews the final head, including the license.
4. **Strict gate.** The release-blocking `release-gate` CI job (`composer validate --strict` plus a `LICENSE` check, run on tag push) was added at `4a7a388`. It must pass once G2 is resolved.
5. **Documentation reconciliation.** Promote or retain the `docs/php-realization-spec.md` status according to the audit outcome. Record evidence in the PR or release notes rather than in normative documents. Update the backlog.
6. **Merge.** The Owner or an authorized reviewer merges PR #1. CI must pass on PHP 8.1–8.5 at the merge commit.
7. **Tag and release.** The `release-gate` job only detects a problem after a tag already exists. So first dispatch `release-gate` (`workflow_dispatch`) on the merged main commit and require a green run, and confirm G6 again. Only then create the annotated tag `v0.1.0` on that same commit, with a GitHub Release whose notes include the evidence links. This step requires explicit Owner authorization to publish.
8. **Adoption follow-up.** Re-pin the Terminology-Core and Calendar-Core pilots from the commit SHA to the tag and re-run their CI. Then update the Codes revision-pinned projection. WP-Kit adapter work follows the [WP-Kit compatibility plan](wp-kit-compatibility-plan.md).

### Integration packet (prepared 2026-12-14)

**Integration record (2026-12-15, steps 1–5 executed).** PR #1 merged at head `3b97ed5` as merge commit `3a1d84cc86f9c0f41178ea29a35eab2b160525c9`; PR #2 merged at head `2b1f47f` as merge commit `3045a7cbf242304134c7b019e66092c8fdf53ed6` (tree `57affc1`). The reviewed SHAs `18c3c07`, `3b97ed5`, `e835fbc`, `d9ab9f9` and `2b1f47f` are ancestors of main. Main push CI 49449103085 and the pre-tag dispatch 49449166938 (including `release-gate`) are green. G6 re-checked: Packagist p2 404, `period` vendor empty. B verified the result independently ([verification](https://github.com/Period-Labs/Prime-Kit/pull/2#issuecomment-7721515103)).

**Release record (2026-12-16, step 6 executed).** The Owner gave the release GO on 2026-12-15 (Codes#8, 11:57 JST). Annotated tag `v0.1.0` (tag object `2baaa202e88a85666635b42677c35b9dfdd0447a`) points to `3045a7cbf242304134c7b019e66092c8fdf53ed6`. Tag CI run 49769230804 passed on PHP 8.1–8.5, including `release-gate`, before the [GitHub Release](https://github.com/Period-Labs/Prime-Kit/releases/tag/v0.1.0) was published. B verified the tag target, CI, release contents and a clean install. The package is not on Packagist; publication needs its own GO. The follow-ups in step 7 are tracked there and are not all complete.

The Owner gave the integration GO on 2026-12-14 (Codes#8, 14:08 JST): steps 1–5 run once B accepts the final heads. Step 6 needed a separate release GO, given on 2026-12-15. Neither GO covers Packagist publication or production deployment.

1. **Holder name.** The Owner specified `Period., Inc.`. The one-line `LICENSE` commit `3b97ed5` goes onto PR #1 by fast-forward after B accepts it, and CI is re-run.
2. **Merge PR #1** at its exact B-accepted head (the SHA from step 1). Use **"Create a merge commit"**, which keeps the reviewed commits and SHAs in history; do not squash or rebase. First mark the PR ready for review. Merging PR #1 first means main gains the workflow, the realization and the core-spec PDM fix before any plan that refers to them.
3. **Merge PR #2** at its exact B-accepted head `2b1f47f`, also with a merge commit. This was simulated beforehand (both merges from `3a4b50e`):
   - The merges of the final heads (`3b97ed5`, `2b1f47f`) are conflict-free in either order, and both orders give the same tree, `57affc1` (independently reproduced by B).
   - On that tree, all seven PDM documents are valid, `composer validate --strict` passes, the `LICENSE` file is present, and PHP 8.1–8.5 each pass 13 smoke checks and 104 tests / 138 assertions, with example md5 `46a1c740`.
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

| Gate | Evidence required | State 2026-12-16 |
|---|---|---|
| G1 Independent audit | B verdict ACCEPT, or REVISE resolved and re-verified, recorded on PR #1 | **Met for the implementation:** B ACCEPT on PR #1 @ `4a7a388` (R1–R6 closed), on the MIT delta PR #3 @ `18c3c07`, and on the final heads `3b97ed5` (PR #5) and `2b1f47f` (PR #6, with PR #4 `d9ab9f9`). B independently verified the integration merge commits ([verification](https://github.com/Period-Labs/Prime-Kit/pull/2#issuecomment-7721515103)) |
| G2 License | Owner decision; `LICENSE` file; composer `license`; copyright holder confirmed | Open source decided by the Owner, and MIT selected by the Planner. `LICENSE` and SPDX are in PR #3 @ `18c3c07`, which **B accepted**. Holder `Period., Inc.` specified by the Owner (2026-12-14), set in `3b97ed5` and **accepted by B**; on main @ `3045a7c` |
| G3 Strict metadata | `composer validate --strict` and the `LICENSE` check pass in the CI `release-gate` job (tag or manual dispatch) | **Met** @ `3045a7c`: `release-gate` succeeded in the pre-tag dispatch (run 49449166938) and on the `v0.1.0` tag push (run 49769230804) |
| G4 Runtime matrix | CI success on PHP 8.1–8.5 at the release commit: smoke, PHPUnit, lint and example | **Met** @ `3045a7c` (tree `57affc1`): PHP 8.1–8.5 succeeded in the main push run 49449103085, the dispatch run 49449166938 and the `v0.1.0` tag run 49769230804 |
| G5 Third-party assets | No bundled third-party code or assets; dev-only PHPUnit | Confirmed by B @ `3395cc3`; `src` unchanged at `4a7a388` |
| G6 Name collision | No conflicting `period/prime-kit` on Packagist and no confusing `Period\PrimeKit` namespace | Checked 2026-12-14 and again at the release on 2026-12-16: `period/prime-kit` is not registered (Packagist p2 returns 404), and the `period` vendor has no packages, so the vendor is not yet claimed. An unrelated vendor `prime-kit` (`prime-kit/boost-guidelines-skills`) exists: different vendor and namespace, so no package collision, but there is brand similarity. Packagist publication and claiming the vendor need separate authorization |
| G7 Pilot consumers | Non-WP consumer CI green against the release ref; real adoption tracked separately | Install-level pilots: B accepted them as preview evidence (Terminology `4b4e3e3` 4/4, Calendar `a565d5e` 5/5); re-pinning them to `v0.1.0` is still to be done. Real adoption (`pilot-consumer`) is **not a release blocker**; it is tracked in the [pilot-consumer plan](prime-kit-pilot-consumer-plan.md). The Owner chose option (A) on 2026-12-14: WP-Kit is the first actual consumer |
| G8 Public hygiene | No credentials, private data or internal-only records in the tree or history | B found none @ `3395cc3`. Executor re-check on main @ `3045a7c` (2026-12-15): no credential, private-key or private-address pattern found. B's scan of the full history of main also found none ([verification](https://github.com/Period-Labs/Prime-Kit/pull/2#issuecomment-7721515103)) |
| G9 Documentation | PDM front matter valid; spec, backlog and README do not over-claim | All PR #1 documents validate locally with the PDM toolchain @ `fad407e` (the core-spec empty-Requirements failure is fixed at `4a7a388`); 7/7 valid on main @ `3045a7c`. PDM is a private repository, so the public CI cannot run it; the evidence is local |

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
