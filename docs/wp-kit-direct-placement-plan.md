---
pdm_version: "0.1"
id: wp-kit-direct-placement-plan
name: WP-Kit Direct Placement Compatibility Plan
slug: wp-kit-direct-placement-plan
type: planning.plan
status: draft
created_at: 2026-12-17
updated_at: 2026-12-17
owners:
  - period-labs
relations:
  - type: related_to
    target: wp-kit-adapter-implementation-plan
  - type: related_to
    target: wp-kit-compatibility-plan
---

# WP-Kit Direct Placement Compatibility Plan

Design proposal for Owner decision and independent audit. It does not authorize a change to WP-Kit, to [WP-Kit PR #15](https://github.com/Period-Labs/WP-Kit/pull/15) or to any site.

## Objective

Let WP-Kit use `period/prime-kit` under Composer without breaking sites that use WP-Kit without Composer.

## Scope

This plan covers the five `Support` classes that PR #15 moves to Prime Kit: `ArgsResolver`, `ArrayUtil`, `ImageUtil`, `TemplateFormatter` and `Value`. Site changes, WP-Kit#13 and the rest of WP-Kit are out of scope.

### The problem

The consumer survey found a WordPress site that keeps a Git checkout of WP-Kit `3cf16fa` in `mu-plugins`, without `vendor/`. The site registers its own PSR-4 autoloader that maps `Period\WpKit\` to the checkout's `src/`.

PR #15 at `2724050` replaces five class bodies with aliases to Prime Kit. In such a site Prime Kit does not exist, so the five `Support` classes, `Application` and `WordPress\TemplateFormatter` stop loading. `WordPress\ThemeResolution`, the only part that the surveyed site's own code uses, still loads.

Merging PR #15 would not change an existing site by itself. A site is affected when its WP-Kit copy is updated.

### The existing usage contract

The WP-Kit README documents Composer only. Direct placement is undocumented, but it works at `3cf16fa` and is in use. This plan treats the following as behavior to preserve:

- The path and class name of each file under `src/`.
- Loading any of the five classes with only a PSR-4 autoloader or a direct `require_once`.
- No need for `vendor/`, for a new file outside `src/`, or for a site loader change.

Classes that need other Composer packages, such as `HtmlDocument`, are outside this contract. `bootstrap.php` fails separately because of [WP-Kit#13](https://github.com/Period-Labs/WP-Kit/issues/13).

### Options compared

| Option | Existing usage contract | Dependency resolution | Distribution | Duplicate implementation |
|---|---|---|---|---|
| **A. Fallback bodies in the five legacy files (recommended)** | Preserved | Composer: Prime Kit through aliases. Without Composer: WP-Kit's own bodies, never Prime Kit | Unchanged: Composer or Git checkout | Five small classes stay in WP-Kit; a test fails if they differ from the pinned Prime Kit |
| B. Bundle a copy of Prime Kit in WP-Kit | Preserved | Without Composer, WP-Kit would declare `Period\PrimeKit\*` for the whole WordPress process, which can clash with another plugin's version | Unchanged | A full second copy, with its license file |
| C. Ship an archive that includes `vendor/` | Broken until each site loads `vendor/autoload.php` | Composer, resolved at build time | New build and release process; a Git checkout no longer works | None in the repository |
| D. Require Composer for direct-placement sites, then merge PR #15 | Broken by design; needs a major version and site migration | Composer only | Every site changes its deployment | None |
| E. Do not adopt Prime Kit in WP-Kit | Preserved | None | Unchanged | Permanent, with no check against drift |

Option A is the only one that adopts Prime Kit under Composer, changes no site and adds no global `Period\PrimeKit` classes. Its cost is that the duplicate code is controlled rather than removed. Options C and D remove it, and stay possible later.

### Design of option A

- `composer.json`, `composer.lock` and `src/Support/prime-kit-aliases.php` stay as in PR #15. Composer loads the alias file through `autoload.files`, so the legacy names are Prime Kit aliases before any legacy file is needed.
- Each of the five legacy files contains its `3cf16fa` class body inside a guard, instead of loading the alias file:

  ```php
  namespace Period\WpKit\Support;

  // Used only without Composer. With Composer, prime-kit-aliases.php has already defined this name.
  if (!class_exists(Value::class, false)) {
      final class Value
      {
          // unchanged body
      }
  }
  ```

- The legacy files never look for Prime Kit. The result therefore does not depend on whether another plugin has loaded some other Prime Kit version.
- A parity test compares the PHP tokens of each fallback class with the class in the installed `period/prime-kit`, ignoring whitespace and comments. Updating the pin without updating the fallback fails the suite.
- Another test loads each legacy file in a separate PHP process without Composer.

Rules for the duplicate code: Prime Kit is the source of truth, nobody edits a fallback body on its own, and no further class is extracted from WP-Kit this way without a new decision.

### Evidence

The Executor built a local prototype on top of `2724050`. It has not been pushed. Results were the same on PHP 8.4 and 8.5:

| Scenario | main `3cf16fa` | PR #15 `2724050` | Option A |
|---|---|---|---|
| PSR-4 autoloader only, no Composer | works | fails | works |
| Direct `require_once` of the five files, no Composer | works | fails | works |
| No Composer, and another plugin has loaded a different Prime Kit | works | fails | works |
| Legacy classes loaded first, Composer afterwards | works | fails | works |
| Composer first, then a direct-placement copy's files | fatal error | works | works |

- "Works" means that the five classes, `Application` and `WordPress\TemplateFormatter` load, and that sample calls return the expected values.
- The last two rows combine the tested copy with the prototype's Composer installation.
- Full WP-Kit suite with Composer, in the default, `-o` and `-a` modes: 1405 tests, 2072 assertions and the one failure that main already has. PR #15 has 1395 tests; the 10 extra are the new parity and no-Composer tests.
- Changing `===` to `==` in one fallback body makes the parity test fail.

Not tested: a real WordPress site, OPcache preloading, and options B to D, which were assessed by design only.

### Known limits

- The reported class name differs: `Period\PrimeKit\Value` with Composer, and `Period\WpKit\Support\Value` without it.
- Without Composer, the legacy classes are not instances of the `Period\PrimeKit` classes. Code that needs the Prime Kit types must use Composer.
- If legacy classes are loaded before Composer, those classes keep the WP-Kit body for that request. Behavior is the same while the parity test passes.

## Steps

1. **Design audit.** B audits this plan. The Owner chooses an option.
2. **Implementation, if option A is chosen.** The Executor adds commits to PR #15 on the isolated branch and updates its changelog, which now says that direct loading needs Composer. The new head replaces `2724050` and needs a new audit by B.
3. **Verification.** Repeat the scenarios above and the full suite, from a clean checkout of the exact head.
4. **Site inventory.** The Owner or site operators list the live sites that use direct placement, with their WP-Kit revision and loader. This is read-only.
5. **Merge decision.** The Owner decides on the WP-Kit merge separately. Each site update is a further decision and is tested on staging first.
6. **Retirement.** Remove the fallback bodies only when no direct-placement site remains and the Owner approves a WP-Kit major version.

Rollback: before the merge, drop the added commits. After the merge, revert it; a direct-placement site stays on its own checkout until it is updated.

## Dependencies

- B's design audit and the Owner's choice of option.
- `period/prime-kit` `v0.1.0` on Packagist: published.
- WP-Kit#13 for `bootstrap.php`, which is independent of this plan.

## Completion

The plan is complete when the Owner has chosen an option, the matching WP-Kit head has B's verdict, the scenarios are verified on that head, and the site inventory is recorded.
