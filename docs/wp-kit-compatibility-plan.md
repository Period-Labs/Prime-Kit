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

1. **Choose the adapter mechanism (recommended: `class_alias`).** Each of the five WP-Kit files becomes a one-line alias:

   ```php
   <?php
   declare(strict_types=1);
   namespace Period\WpKit\Support;
   class_alias(\Period\PrimeKit\ArrayUtil::class, ArrayUtil::class);
   ```

   Rationale:
   - `final` classes cannot be extended, so subclass adapters are impossible for four of the five classes.
   - Forwarding wrappers would duplicate every signature and risk drift.
   - An alias keeps type identity, so `instanceof`, parameter types and `WordPress\TemplateFormatter extends Support\TemplateFormatter` keep working.

   Observable difference: `get_class()` and `static::class` report the `Period\PrimeKit` name. The Executor found no identity-by-name use in WP-Kit `src`. Consumers must be checked in step 5.

   Prototype evidence, from the Executor on 2026-12-14 in a scratch copy (not pushed): WP-Kit `3cf16fa` `src` with the five files replaced by aliases, loaded against Prime Kit `3395cc3`. Seven of seven checks passed: alias identity, static calls, `WordPress\TemplateFormatter` extending the aliased base class with `format` working, and `get_class` reporting the Prime Kit name. Prime Kit `src` is byte-identical at `4a7a388`.

   Rejected alternative: per-method delegation wrappers. These are acceptable only if the audit or the Owner rejects aliases, for example because of IDE or static-analysis tooling needs.

2. **Add the dependency.** WP-Kit `composer.json` adds `"period/prime-kit": "0.1.0"` (an exact pin, as a VCS repository entry until Packagist is authorized). Prime Kit's PHP >= 8.1 requirement is within WP-Kit's effective PHP >= 8.4, which the locked symfony 8 packages impose.

3. **Check loading paths.** `bootstrap.php` uses `require_once` on `src/Support/ArgsResolver.php` directly. The alias then needs `Period\PrimeKit\ArgsResolver` to be autoloadable, so Composer's `vendor/autoload.php` must be loaded first. The WP-Kit README already requires this. Deployments that copy WP-Kit without `vendor/` would fail fatally and must be identified before rollout.

4. **Verify on a WP-Kit branch.** Use a draft PR, never main. Run WP-Kit's unchanged existing tests: `tests/Support/{ArgsResolver,ArrayUtil,Value,ImageUtil,TemplateFormatter}Test.php`, `tests/WordPress/{TemplateFormatter,StartHtmlRenderer,ImageTagRenderer}Test.php` and `tests/ApplicationTest.php`. Then add:
   - an alias identity test: `new \Period\WpKit\Support\ArgsResolver() instanceof \Period\PrimeKit\ArgsResolver`;
   - a check that `WordPress\TemplateFormatter` still extends the base class;
   - a bootstrap smoke check that loads `vendor/autoload.php` and then `bootstrap.php` with `ABSPATH` defined.

   The full WP-Kit suite must stay green with no edits to the existing assertions.

5. **Consumer impact survey.** List known WP-Kit consumers from the Repository Registry. Search them for the five class names and for `get_class`/`::class` string comparisons. Record the results; do not change consumers.

6. **Independent review and merge.** An Evaluator reviews the WP-Kit adapter PR. The Owner approves the merge and the WP-Kit version bump. The CHANGELOG notes the new dependency and the deprecation path. Removing the old namespace is not planned and needs a separate decision.

## Dependencies

- Prime Kit `v0.1.0` released according to the [release plan](prime-kit-php-release-plan.md). Gates G1 (audit) and G2 (license) are mandatory: WP-Kit cannot depend on an unlicensed package.
- Behavior at Prime Kit `4a7a388` is identical to WP-Kit, and the R1–R5 contract tests pin it. Any future contract change, such as the optional items in the release plan, must preserve WP-Kit's existing test expectations. Otherwise they need an explicit compatibility decision, and possibly WP-Kit-side shims, before step 4.
- Owner authorization for WP-Kit PRs, and agreement from WP-Kit's own Actor, because WP-Kit has its own work orders.

## Completion

The plan is complete when all of the following hold:

- A WP-Kit draft PR exists that implements steps 1–4, with CI green and the existing tests unmodified.
- The consumer survey from step 5 is recorded.
- An independent review is recorded.
- The backlog item `wp-kit-compatibility` is updated with evidence links.

The merge itself and any consumer adoption are separate, Owner-approved actions.
