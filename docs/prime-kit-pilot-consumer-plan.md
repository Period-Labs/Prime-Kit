---
pdm_version: "0.1"
id: prime-kit-pilot-consumer-plan
name: Prime Kit Pilot Consumer Plan
slug: prime-kit-pilot-consumer-plan
type: planning.plan
status: draft
created_at: 2026-12-14
updated_at: 2026-12-14
owners:
  - period-labs
relations:
  - type: depends_on
    target: prime-kit-php-release-plan
  - type: related_to
    target: prime-kit-backlog
  - type: related_to
    target: wp-kit-compatibility-plan
---

# Prime Kit Pilot Consumer Plan

Draft by the Executor for backlog item `pilot-consumer`. It records where real adoption is and is not justified, so that the Owner can choose the pilot target. It authorizes no change to any consumer repository.

## Objective

Show that the released `period/prime-kit` replaces or serves **existing functionality** in at least one non-WordPress project. Evidence must cover: an exact version pin, unchanged consumer behavior (the consumer's own tests stay green before and after), and recorded usage instructions. Prime Kit is adopted only where it adds value over native PHP or the consumer's established libraries. Prime Kit policy prefers native and established solutions and forbids wrappers kept only for their own sake.

## Scope

Survey performed 2026-12-14 by the Executor. It was read-only: pattern searches plus manual review, with no changes. It covered the default branches and open implementation PRs as of that date.

| Candidate | Language and state | Fit for the five operations | Finding |
|---|---|---|---|
| Calendar-Core | PHP 8.1+ reference implementation (MVP PR #3, draft, under its own audit) | Low | Input decoding already uses native `array_key_exists` and `array_is_list`, with typed validation and errors, which Prime Kit does not provide. The MVP has no option composition (`ArgsResolver`) and no image or template code. Replacing native calls would add a dependency without benefit |
| Calendar-Core pilot (PR #2) | Isolated example | Install-level only | 5/5 at `19e882e`/`3395cc3` (B). `ArgsResolver` deep merge shows real value for display-option composition, but there is no such production code yet |
| Terminology-Core | **Python** MVP (PR #3) | None (PHP) | The PHP realization does not apply. The PHP pilot (PR #2, 4/4) only demonstrates `ArrayUtil::get`, which `array_key_exists` already covers (B). A Python realization is not started; this is only a *candidate demand signal* |
| Other organization PHP applications (5 private repositories: 4 Laravel, 1 plain PHP; names recorded on Period-Inc/Codes#8) | Production apps | None found | The Laravel apps use `Illuminate\Support\Arr` and native operations. A pattern search found no deep option merge, `{{ }}` formatter, aspect-ratio code or comparable duplicated helpers |
| WP-Kit | PHP, WordPress | High (the source of the code) | The only verified existing consumer of all five operations. It is WordPress, so it does not satisfy the "non-WordPress" criterion of CU-001 by itself |

Conclusion: with the current five operations, **no existing non-WordPress feature in the surveyed repositories would justify adoption.** A forced replacement would contradict native-first. The Owner chose option (A) on 2026-12-14 (Codes#8, 14:08 JST): WP-Kit is the first actual consumer, and non-WordPress usage is not forced without value.

## Steps

1. **Owner decision on the pilot target.** Decided 2026-12-14: **(A)**. Actual WP-Kit adoption is prepared after the release; WP-Kit production and licensing are not changed implicitly, and WP-Kit#13 and the adapter are tracked separately. The options were:
   - **(A) Recommended.** Treat the WP-Kit adapter (see the [compatibility plan](wp-kit-compatibility-plan.md)) as the first adoption into existing functionality. Keep the Calendar-Core and Terminology-Core PHP pilots as install-level evidence pinned to the release tag. Leave `pilot-consumer` (non-WordPress) open until a consumer with demonstrated need appears.
   - **(B)** Choose a specific non-WordPress feature where the Owner already sees duplicated logic. The Executor then repeats the survey on that feature before any change.
   - **(C) Not recommended.** Replace native calls in Calendar-Core or the Laravel apps. This adds a dependency without benefit.
2. **After the release tag** (no Prime Kit change needed):
   - Re-pin the two install-level pilots from `dev-feature/php-realization#<sha>` to `"period/prime-kit": "0.1.0"`, using a VCS repository until Packagist is authorized.
   - Re-run their CI, and record the Composer-installed reference and the results.
   - These pilot PRs live in the Core repositories. They are changed only within CU-001 authority and without touching Core main or domain contracts, and their merge is the Core Owner's decision.
3. **For a chosen real target** (option A, or B once approved):
   - Record the baseline test result of the consumer at an exact commit.
   - Introduce the exact version pin on a draft branch, replacing only the duplicated logic.
   - Re-run the consumer's unchanged tests, and add a test for the replaced behavior where none exists.
   - Record usage, the version pin and the results on the consumer's PR, and have it independently reviewed.
4. **Report.** Link the evidence from Period-Inc/Codes#8 and update backlog item `pilot-consumer` only after the evidence is verified.

## Dependencies

- Prime Kit `v0.1.0` tagged per the [release plan](prime-kit-php-release-plan.md). A pilot must pin a tag, not a branch reference, because the branch is deleted after merge.
- For option A: the WP-Kit compatibility work, Owner authorization for WP-Kit changes, and the WP-Kit Actor's agreement. The bootstrap smoke check depends on WP-Kit#13.
- Calendar-Core MVP PR #3 is under its own Executor/Evaluator cycle. This plan does not touch it.

## Completion

The plan is complete when the Owner has chosen the target, and that target has an exact-version Prime Kit pin with the consumer's tests unchanged and green, an independent review and recorded usage. The backlog item `pilot-consumer` is reconciled with links to that evidence. Install-level pilots re-pinned to the tag count as supporting evidence only.
