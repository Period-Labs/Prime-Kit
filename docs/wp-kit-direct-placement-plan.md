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

Let WP-Kit use `period/prime-kit` without breaking sites that use WP-Kit without Composer, and without keeping a second implementation in WP-Kit.

## Scope

This plan covers the five `Support` classes that PR #15 moves to Prime Kit: `ArgsResolver`, `ArrayUtil`, `ImageUtil`, `TemplateFormatter` and `Value`. Site changes, WP-Kit#13 and the rest of WP-Kit are out of scope.

### Recommendation

1. Keep PR #15 at `2724050` unmodified, so WP-Kit has no duplicate implementation.
2. Sites that use only unaffected classes need no change.
3. A site that uses an affected class without Composer places Prime Kit next to WP-Kit (option F).
4. Keep the original class bodies in WP-Kit (option A) only if a site needs an affected class and its loader cannot be changed. This needs an explicit, time-limited Owner exception.

No site that needs step 3 or 4 has been found. The inventory of live servers must confirm this before the WP-Kit merge.

### The problem

A known WordPress site keeps a Git checkout of WP-Kit `3cf16fa` in `mu-plugins`, without `vendor/`. Its own PSR-4 autoloader maps `Period\WpKit\` to the checkout's `src/`. The WP-Kit README documents Composer only, but this direct placement works at `3cf16fa`.

PR #15 replaces five class bodies with aliases to Prime Kit. Without Composer, and without Prime Kit on the site, this happens:

| WP-Kit part | With PR #15, no Composer, no Prime Kit |
|---|---|
| The five `Support` classes | Do not load |
| `Application`, `pwk()`, `Infrastructure\Shortcode\ButtonShortcode` | Fail, because `Application` creates an `ArgsResolver` |
| `WordPress\TemplateFormatter` | Does not load, because its parent is missing |
| `WordPress\ImageTagRenderer`, and its subclass `WordPress\ImageRenderer` | Load, but `render()` fails |
| `WordPress\StartHtmlRenderer`, and `WordPress\DocumentRenderer`, which uses it | Load, but `render()` fails |
| `WordPress\ShortcodeRegistrar` | Loads, but its `[document]` shortcode fails; `[title]` and `[site_name]` work |
| `WordPress\ThemeResolution\*` | Works |
| `src/Legacy/*`, including the WPCF plugin | Unchanged; it does not refer to any namespaced WP-Kit class |

This plan calls every class in the rows above `ThemeResolution` an **affected class**. The list comes from following class references through all 210 classes in `src/` outside `Legacy` at `3cf16fa`, and B's separate check found the same classes. It is valid only for that revision: for any other WP-Kit revision, or a class that is not listed, check for indirect use of the five `Support` classes before calling a site unaffected.

`pwk()` also needs `bootstrap.php`, which already fails because of [WP-Kit#13](https://github.com/Period-Labs/WP-Kit/issues/13).

Merging PR #15 does not change an existing site by itself. A site is affected when its WP-Kit copy is updated.

### Site inventory

Read-only survey by the Executor on 2026-12-17. Names of private repositories and sites are recorded on Codes#8 only.

Coverage: the tips of all branches (1,840) in the 69 non-empty repositories mirrored from the Executor's account, the default branches of three very small repositories, and the local working copies and site restore on the Executor's workstation.

| Group | Found | Effect of PR #15 |
|---|---|---|
| (a) Direct placement, only unaffected classes | 1 site; it uses only `ThemeResolution`. Its CI also pins `3cf16fa` | None |
| (b) Direct placement, affected classes | **None** | Would fail without option F or A |
| (c) Composer dependency on WP-Kit | None | Works through Packagist |
| (d) Legacy only: the theme uses WPCF filters or its own copy of WP-Custom-Utility | 6 site repositories | None |

For the site in group (a), the Executor ran its own loader file with stubbed WordPress functions, and its repository's own theme-bridge test, against `3cf16fa` and `2724050` on PHP 8.4 and 8.5. The results were identical, and no `Support` or Prime Kit class was loaded.

**Not covered:** live servers, databases, other workstations, and code that is in no accessible repository. An operator can check a server with these read-only commands, run in the WordPress root. They follow symlinks, which is needed when, for example, `wp-content/mu-plugins` is a symlink:

```sh
# WP-Kit copies
find -L . -path '*/src/Support/ArgsResolver.php'
# Code that uses WP-Kit; ignore matches inside the copies found above
grep -RnE 'Period\\+WpKit|pwk\(' --include='*.php' .
```

Then check outside the WordPress root, because a site can load WP-Kit from any path:

- Read the paths in the loader code that `grep` finds, and any constant they use. `wp-config.php` can be one level above the WordPress root.
- Run the `find` command in those locations and in any other directory where the server keeps shared code.

Record for each site: the directories searched, any permission errors, the WP-Kit revision and path, the classes used, and the group.

- **Group (b):** WP-Kit is placed directly, and code outside the WP-Kit copy uses an affected class.
- **Group (a):** WP-Kit is placed directly, and every class used has been checked and is unaffected.
- **Group (c):** WP-Kit is loaded only through Composer's `vendor/autoload.php`.
- **Not used:** both commands find nothing, the locations outside the WordPress root were also searched, and nothing was unreadable. An empty result alone is not enough.
- **Unconfirmed:** anything else.

### Options compared

| Option | Existing usage | Dependency resolution | Distribution | Duplicate implementation |
|---|---|---|---|---|
| **F. Prime Kit next to WP-Kit (recommended for group (b))** | Class names and paths preserved; the site adds one loader prefix | The site's loader finds the Prime Kit checkout; with Composer, the package | WP-Kit unchanged; the site adds a Prime Kit `v0.1.0` checkout | **None** |
| A. Fallback bodies in the five legacy files | Preserved with no site change | Composer: Prime Kit. Without Composer: WP-Kit's own bodies | Unchanged | Five classes stay in WP-Kit |
| B. Bundle a copy of Prime Kit in WP-Kit | Preserved | WP-Kit declares `Period\PrimeKit\*` globally | Unchanged | A full second copy |
| C. Ship an archive that includes `vendor/` | Each site must load `vendor/autoload.php` | Composer, at build time | New build and release process | None |
| D. Require Composer | Group (a) unaffected; group (b) must migrate | Composer only | Only group (b) sites change | None |
| E. Do not adopt Prime Kit in WP-Kit | Preserved | None | Unchanged | Permanent, with no drift check |

Merging PR #15 as it is has no effect on group (a). Options F, A, C and D differ only for group (b).

### Design of option F

WP-Kit needs no new code. The site does the following:

1. Check out Prime Kit at tag `v0.1.0` (commit `3045a7cbf242304134c7b019e66092c8fdf53ed6`) next to the WP-Kit checkout. This is the version that PR #15 pins.
2. Map a second prefix in its existing loader:

   ```php
   $prefixes = [
       'Period\\WpKit\\'    => WPMU_PLUGIN_DIR . '/wp-kit-lib/src/',
       'Period\\PrimeKit\\' => WPMU_PLUGIN_DIR . '/prime-kit-lib/src/',
   ];
   ```

3. Deploy Prime Kit and the loader change **before** updating WP-Kit. On `3cf16fa` the extra prefix is unused, so this order has no broken state. Roll back in the reverse order.

Rules: when WP-Kit changes its Prime Kit pin, the site updates both checkouts together. The site never edits its Prime Kit checkout.

Limits:

- `Period\PrimeKit` classes are global. If another plugin loads a different Prime Kit first, WP-Kit uses that version. Composer has the same limit between plugins.
- If Prime Kit is missing, PHP warns that the `Period\PrimeKit` class was not found, and the affected classes fail as described above.

### Option A, only as an exception

Option A puts each original class body back inside `if (!class_exists(X::class, false)) { … }`. It works in every tested scenario with no site change.

**Policy conflict.** Option A contradicts two existing rules:

- The CU-001 direction on Codes#8 not to merge duplicate code into WP-Kit main.
- The [compatibility plan](wp-kit-compatibility-plan.md), which says that duplicate implementations are removed from WP-Kit once the adapter is verified.

It therefore needs an explicit Owner exception to both. The exception names the site that needs it, an end date or removal condition, and the matching amendment to the compatibility plan. The Executor does not assume this approval.

**Conditions if it is approved:**

- The drift test compares the **whole file** with the installed Prime Kit file. Only the namespace, the guard, comments and whitespace may differ.
- The drift test can run on its own.
- The full suite, including the drift test, passes on the exact head that will be merged. WP-Kit has no CI, so this is a merge condition: either CI is added with the WP-Kit owner's agreement, or a recorded run on that head is attached to the PR. The same applies to every later change of the pin or of a fallback file.
- Nobody edits a fallback body on its own, and no other class is handled this way.

Further limits: the classes are not instances of the `Period\PrimeKit` classes without Composer, and loading these files before those of an older WP-Kit copy is a fatal redeclaration.

### Evidence

Run on PHP 8.4 and 8.5 with the same results. "Works" means that all affected classes load and sample calls, including every `render()` method and the `[document]` shortcode, succeed.

| Scenario, unmodified PR #15 `2724050` | Result |
|---|---|
| WP-Kit loader only | fails for the affected classes; `ThemeResolution` works |
| Option F, either loader order | works |
| Option F, direct `require_once` of the five legacy files | works |
| Option F, then Composer is loaded | works |
| Composer first, then option F and the five legacy files | works |
| Option F, but a different Prime Kit is already loaded | uses the other version; calls it does not support fail |

`3cf16fa` with the WP-Kit loader only works. B independently confirmed option F for all affected classes. On a test directory with a symlinked `mu-plugins`, the commands above found the WP-Kit copy and the loader; the same commands without `-L` and `-R` found neither.

For option A, a local prototype that has not been pushed was updated with the whole-file drift test. The test now catches a removed `declare(strict_types=1)`, an added namespaced `array_keys()`, and `===` changed to `==`. It runs on its own (10 tests). The full suite gives 1405 tests, 2077 assertions and only the failure that WP-Kit main already has.

Not tested: a real WordPress site. Options B to E were assessed by design only.

## Steps

The inventory comes before the choice of option.

1. **Repository inventory.** Done; see above.
2. **Live-server inventory.** The Owner or site operators run the read-only check and record the result for each site on Codes#8. A site marked unconfirmed counts as open. Until then, direct-placement sites stay on `3cf16fa`.
3. **Design audit.** B audits this revision.
4. **Choice by the Owner, based on the inventory.**
   - No site in group (b) and none unconfirmed: use PR #15 unmodified. No duplicate code and no site change.
   - Sites in group (b) whose loader can be changed: option F for those sites.
   - Sites in group (b) whose loader cannot be changed: keep them on `3cf16fa`, or approve option A as an exception.
5. **Documentation.** Propose a WP-Kit README note about option F in a separate pull request, so the audited head `2724050` does not change.
6. **WP-Kit merge.** A separate Owner decision. If option A is chosen, the new head first needs its own audit.
7. **Site updates.** Each one is a further Owner decision and is tested on staging first.

Rollback: revert the WP-Kit merge. A direct-placement site returns to its previous checkout.

## Dependencies

- The live-server inventory from the Owner or site operators.
- B's design audit and the Owner's choice.
- `period/prime-kit` `v0.1.0` on Packagist: published.
- WP-Kit#13 for `bootstrap.php`, which is independent of this plan.

## Completion

The plan is complete when the live-server inventory is recorded, the Owner has chosen a route based on it, and the WP-Kit head to be merged has B's verdict for that route.
