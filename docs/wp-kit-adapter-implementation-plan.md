---
pdm_version: "0.1"
id: wp-kit-adapter-implementation-plan
name: WP-Kit Adapter Implementation Plan
slug: wp-kit-adapter-implementation-plan
type: planning.plan
status: draft
created_at: 2026-12-15
updated_at: 2026-12-15
owners:
  - period-labs
relations:
  - type: implements
    target: wp-kit-compatibility-plan
  - type: depends_on
    target: prime-kit-php-release-plan
  - type: related_to
    target: prime-kit-pilot-consumer-plan
---

# WP-Kit Adapter Implementation Plan

Executor draft, prepared 2026-12-15 under the Owner direction relayed on Period-Inc/Codes#8 (c7714412949): prepare the WP-Kit adapter implementation on a separate branch, track WP-Kit#13, and make no production changes. WP-Kit is the first actual consumer (pilot option A). This document is a plan only. It does not authorize creating a WP-Kit branch or PR, changing WP-Kit main, or changing WP-Kit licensing.

## Objective

Turn the mechanism chosen in the [compatibility plan](wp-kit-compatibility-plan.md) into an exact, reviewable change set for WP-Kit. The change set makes WP-Kit consume the released `period/prime-kit` 0.1.0 for the five extracted operations, with every `Period\WpKit\Support\*` name, signature and observed behavior preserved.

## Scope

Baseline facts, checked read-only on 2026-12-15:

- WP-Kit main is `3cf16fa1435a868c4f0da694136425c5d9d6567b`, unchanged since the compatibility plan.
- In WP-Kit `src`, the five classes are used by `Application.php`, `WordPress/ImageTagRenderer.php`, `WordPress/StartHtmlRenderer.php` and `WordPress/TemplateFormatter.php`. `bootstrap.php` loads `Support/ArgsResolver.php` with `require_once`.
- WP-Kit has no `LICENSE` file, no `license` field in `composer.json`, and no GitHub Actions workflow. Verification evidence is therefore produced locally in official `php:8.x-cli` containers and attached to the PR.
- WP-Kit#13 (bootstrap path defect) is open and owned by WP-Kit's Actor.
- WP-Kit PR #12 (`feature/extract-custom-utility-php`, the extraction source) is open. The adapter branch is based on main, not on PR #12, and does not modify it.

Planned change set on the WP-Kit branch `feature/prime-kit-adapter` (created only after the entry criteria below are met):

| File | Change |
|---|---|
| `composer.json` | Add `"period/prime-kit": "0.1.0"` to `require`. Add a `repositories` entry of type `vcs` for `https://github.com/Period-Labs/Prime-Kit` until Packagist publication is authorized. Add `"files": ["src/Support/prime-kit-aliases.php"]` to `autoload`. |
| `composer.lock` | Regenerated with `composer update period/prime-kit` only; no other package moves. The diff is checked to touch only the `period/prime-kit` entry and the content hash. |
| `src/Support/prime-kit-aliases.php` | New. The guarded static-closure alias block from the compatibility plan, verbatim. |
| `src/Support/{ArgsResolver,ArrayUtil,ImageUtil,TemplateFormatter,Value}.php` | The class body is replaced by `require_once __DIR__ . '/prime-kit-aliases.php';` (after `<?php` and `declare(strict_types=1);`). Paths are kept for direct `require_once` callers. |
| `tests/Support/PrimeKitAdapterTest.php` | New. Alias identity for all five names, `WordPress\TemplateFormatter` subclass check, and a static-call smoke check. |
| `CHANGELOG.md` | One entry: new dependency on `period/prime-kit` 0.1.0 (MIT), the alias mechanism, and the `get_class()` naming difference. |

Out of scope: `src/WordPress/*` (unchanged), other `Support` classes, `bootstrap.php` (WP-Kit#13 is fixed by WP-Kit's Actor), WP-Kit CI introduction, consumer projects, and any WP-Kit license decision.

## Steps

1. **Entry criteria.** All of the following are recorded on Codes#8 before any WP-Kit branch is created:
   - Prime Kit `v0.1.0` is tagged under a release GO (the adapter pins a tag, not a branch).
   - The Owner authorizes a draft PR on WP-Kit for this change set.
   - WP-Kit's Actor agrees, because WP-Kit has its own work orders.
   - The Owner has noted the licensing interaction: WP-Kit has no declared license and would depend on an MIT package. Adding the dependency does not change WP-Kit's license, and the MIT notice ships with the package in `vendor/`. No implicit WP-Kit license change is made.
2. **Baseline.** On the exact WP-Kit main commit the branch is cut from, run the full suite in PHP 8.4 and 8.5 under default, `-o` and `-a` autoloading, and record counts. At `3cf16fa`, the baseline is 1382 tests and 2036 assertions with 1 pre-existing failure (`ThemeResolutionRuntimeTest`) and 1 skipped.
3. **Implement** the change set above as one commit per concern: dependency and lock; alias file and legacy files; new test; changelog.
4. **Verify**, attaching the output to the PR:
   - Full suite in the same 6 configurations: identical counts to the baseline plus the new adapter tests, with no edits to existing assertions.
   - The adapter checks from the compatibility plan, including a direct `require_once` of each legacy file after `vendor/autoload.php`.
   - `composer validate` (non-strict, because WP-Kit declares no license) and a lock diff limited to `period/prime-kit`.
   - The bootstrap smoke check (`vendor/autoload.php`, then `bootstrap.php` with `ABSPATH` defined), recorded against the baseline. It is expected to fail until WP-Kit#13 is fixed; that result is not an adapter failure.
   - `get_class()` and `::class` string comparisons searched in WP-Kit `src`; any hit is reported.
5. **Consumer survey** (compatibility plan step 5), read-only: WP-Kit consumers from the Repository Registry, searched for the five names, class-name string comparisons and `classmap-authoritative` use. Names of private repositories are reported on Codes#8 only.
6. **Review and hand-off.** Evaluator B audits the exact WP-Kit PR head. Merge, the WP-Kit version bump and any consumer update are separate Owner decisions.

Rollback: before merge, close the draft PR. After merge, revert the merge commit; the five legacy class bodies return and the Prime Kit dependency is removed. No data or runtime state is involved.

## Dependencies

- Prime Kit `v0.1.0` tag (release GO pending). Integration on main is complete at `3045a7c`.
- Owner authorization for the WP-Kit draft PR and WP-Kit Actor agreement.
- WP-Kit#13 for the bootstrap smoke check only.
- Packagist publication is not required; the VCS repository entry is used until it is authorized.

## Completion

The plan is complete when the WP-Kit draft PR exists with the change set above, the verification output from step 4 and the consumer survey are recorded, and B has given a verdict on the exact head. Backlog items `wp-kit-compatibility` and `pilot-consumer` are reconciled with links to that evidence only after B's verdict.
