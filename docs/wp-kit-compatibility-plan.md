---
pdm_version: "0.1"
id: wp-kit-compatibility-plan
name: WP-Kit Compatibility Adapter Plan
slug: wp-kit-compatibility-plan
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
---

# WP-Kit Compatibility Adapter Plan

Draft by the Executor for backlog item `wp-kit-compatibility`. This plan is not authorization to change WP-Kit main or to migrate any consumer.

## Objective

Make WP-Kit depend on the released `period/prime-kit` package for the five extracted operations while keeping every existing `Period\WpKit\...` class name, call signature and observed behavior. No WP-Kit consumer is required to rewrite code. Duplicate implementations are removed from WP-Kit only after the adapter has been verified.

## Scope

The adapter covers these WP-Kit classes, located in `Period-Labs/WP-Kit` (transferred from Period-Inc; the old name redirects) and observed at main `3cf16fa`:

| WP-Kit class | Prime Kit class | Kind | Known WP-Kit dependents |
|---|---|---|---|
| `Period\WpKit\Support\ArgsResolver` | `Period\PrimeKit\ArgsResolver` | final, instance | `Application`; `bootstrap.php` (`require_once`) |
| `Period\WpKit\Support\ArrayUtil` | `Period\PrimeKit\ArrayUtil` | final, static | none outside tests |
| `Period\WpKit\Support\Value` | `Period\PrimeKit\Value` | final, static | none outside tests |
| `Period\WpKit\Support\ImageUtil` | `Period\PrimeKit\ImageUtil` | final, static | `WordPress\ImageTagRenderer` |
| `Period\WpKit\Support\TemplateFormatter` | `Period\PrimeKit\TemplateFormatter` | non-final, instance | `WordPress\StartHtmlRenderer`; subclass `WordPress\TemplateFormatter` (deprecated) |

Out of scope:

- `WordPress\TemplateFormatter`. It is WordPress-specific (`apply_filters`) and stays in WP-Kit, extending the aliased base class.
- Other `Support` classes (Date, Calendar, StringUtil, Url, Http*, Html*, Encoding, CssName, LineEnding, CookieJar). These are candidates for backlog item `inventory-remaining`.
- `src/Legacy`.
- Bulk rewriting of consumer projects.

## Steps

1. **Choose the adapter mechanism: guarded `class_alias` registered through Composer `autoload.files`.** WP-Kit gains a single alias file, `src/Support/prime-kit-aliases.php`:

   ```php
   <?php
   declare(strict_types=1);
   (static function (): void {
       foreach (['ArgsResolver', 'ArrayUtil', 'ImageUtil', 'TemplateFormatter', 'Value'] as $name) {
           $legacy = 'Period\\WpKit\\Support\\' . $name;
           if (!class_exists($legacy, false)) {
               class_alias('Period\\PrimeKit\\' . $name, $legacy);
           }
       }
   })();
   ```

   The static closure keeps `$name` and `$legacy` out of the including scope (B's non-blocking note on `e835fbc`). WP-Kit `composer.json` lists that file under `autoload.files`. Each of the five legacy files, such as `src/Support/ArrayUtil.php`, keeps its path and contains only `require_once __DIR__ . '/prime-kit-aliases.php';`. That way direct `require_once` callers like `bootstrap.php` keep working, and the guard prevents a double declaration.

   **Why not one-line alias files:** Composer's `--classmap-authoritative` (`-a`) builds its classmap from class *declarations*. A file that only calls `class_alias` declares nothing, so under `-a` the legacy names do not exist, and `WordPress\TemplateFormatter` (which extends `Support\TemplateFormatter`) fails fatally. B reported this as P1 and the Executor reproduced it. An `autoload.files` entry is loaded on every `vendor/autoload.php` include, whatever the autoloader optimization. The cost is that all five Prime Kit classes load eagerly, which is negligible for five small classes.

   Rationale for aliases in general:
   - `final` classes cannot be extended, so subclass adapters are impossible for four of the five classes.
   - Forwarding wrappers would duplicate every signature and risk drift.
   - An alias keeps type identity, so `instanceof`, parameter types and `WordPress\TemplateFormatter extends Support\TemplateFormatter` keep working.

   Observable difference: `get_class()` and `static::class` report the `Period\PrimeKit` name. The Executor found no identity-by-name use in WP-Kit `src`. Consumers must be checked in step 5.

   Prototype evidence, from the Executor on 2026-12-14 in a scratch copy, not pushed: WP-Kit `3cf16fa` with the mechanism above, plus a `period/prime-kit` path dependency on Prime Kit `18c3c07`, on PHP 8.5.
   - Under the default autoloader, `-o` and `--classmap-authoritative`, all four checks pass, both through `vendor/autoload.php` and with an extra direct `require_once` of the legacy files: alias identity, static calls, `WordPress\TemplateFormatter` being a subclass of the Prime Kit base, and `format` working.
   - The full WP-Kit suite under `-a` gives 1382 tests and 2036 assertions with the single pre-existing failure `ThemeResolutionRuntimeTest` (also failing on unmodified main), and 1 skipped. This matches B's independent result.

   Rejected alternatives:
   - Per-method delegation wrappers. These are acceptable only if the Owner rejects aliases, for example because of IDE or static-analysis tooling needs.
   - Unguarded one-line alias files, rejected because of `-a`.

2. **Add the dependency.** WP-Kit `composer.json` adds `"period/prime-kit": "0.1.0"` (an exact pin, as a VCS repository entry until Packagist is authorized). Prime Kit's PHP >= 8.1 requirement is within WP-Kit's effective PHP >= 8.4, which the locked symfony 8 packages impose.

3. **Check loading paths.**
   - `bootstrap.php` uses `require_once` on `src/Support/ArgsResolver.php` directly. Through the alias file, this needs `Period\PrimeKit\*` to be autoloadable, so Composer's `vendor/autoload.php` must be loaded first. The WP-Kit README already requires this.
   - Deployments that copy WP-Kit without `vendor/` would fail fatally and must be identified before rollout.
   - The mechanism must work under every Composer autoloader mode: default, `-o`/`--optimize-autoloader` and `-a`/`--classmap-authoritative`.
   - **Pre-existing WP-Kit defect (P2):** `bootstrap.php:10` requires `src/Infrastructure/WordPress/ScriptStyleRegistrar.php`, which does not exist (the class is at `src/WordPress/ScriptStyleRegistrar.php`). So `bootstrap.php` already fails on unmodified main `3cf16fa`. This is tracked separately as [Period-Labs/WP-Kit#13](https://github.com/Period-Labs/WP-Kit/issues/13), and WP-Kit's own Actor owns the fix. Prime Kit workers do not fix it, and it is not an adapter regression.

4. **Verify on a WP-Kit branch.** Use a draft PR, never main. Run WP-Kit's unchanged existing tests: `tests/Support/{ArgsResolver,ArrayUtil,Value,ImageUtil,TemplateFormatter}Test.php`, `tests/WordPress/{TemplateFormatter,StartHtmlRenderer,ImageTagRenderer}Test.php` and `tests/ApplicationTest.php`. Then add:
   - an alias identity test: `new \Period\WpKit\Support\ArgsResolver() instanceof \Period\PrimeKit\ArgsResolver`;
   - a check that `WordPress\TemplateFormatter` still extends the base class;
   - autoloader-mode checks: rerun the identity and subclass checks, and the full suite, after `composer dump-autoload`, `-o` and `--classmap-authoritative`;
   - a bootstrap smoke check that loads `vendor/autoload.php` and then `bootstrap.php` with `ABSPATH` defined. This check is expected to fail until WP-Kit#13 is fixed. Until then, record its result against the WP-Kit baseline rather than treating it as an adapter failure.

   The full WP-Kit suite must give the same result as the baseline on the same WP-Kit commit, with no edits to the existing assertions. At `3cf16fa` the baseline is 1382 tests with 1 pre-existing failure.

5. **Consumer impact survey.** List known WP-Kit consumers from the Repository Registry. Search them for the five class names, for `get_class`/`::class` string comparisons, and for `--classmap-authoritative`/`-a` or `classmap-authoritative` config in their deploy scripts and `composer.json`. Record the results; do not change consumers.

6. **Independent review and merge.** An Evaluator reviews the WP-Kit adapter PR. The Owner approves the merge and the WP-Kit version bump. The CHANGELOG notes the new dependency and the deprecation path. Removing the old namespace is not planned and needs a separate decision.

## Dependencies

- Prime Kit `v0.1.0` released according to the [release plan](prime-kit-php-release-plan.md). Gates G1 (audit) and G2 (license, MIT prepared and accepted by B, holder name pending Owner confirmation) are mandatory.
- Behavior at Prime Kit `4a7a388` is identical to WP-Kit, and the R1–R5 contract tests pin it. Any future contract change, such as the optional items in the release plan, must preserve WP-Kit's existing test expectations. Otherwise they need an explicit compatibility decision, and possibly WP-Kit-side shims, before step 4.
- WP-Kit#13 (bootstrap path) fixed by WP-Kit's Actor before the bootstrap smoke check can pass. The rest of the adapter verification does not depend on it.
- Owner authorization for WP-Kit PRs, and agreement from WP-Kit's own Actor, because WP-Kit has its own work orders.

## Completion

The plan is complete when all of the following hold:

- A WP-Kit draft PR exists that implements steps 1–4, with CI green and the existing tests unmodified.
- The consumer survey from step 5 is recorded.
- An independent review is recorded.
- The backlog item `wp-kit-compatibility` is updated with evidence links.

The merge itself and any consumer adoption are separate, Owner-approved actions.
