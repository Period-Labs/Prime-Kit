# Prime Kit

**Write less. Express more.**

Prime Kit is a language-independent collection of reusable software operations, designed to make code express intent rather than repeatedly describe implementation mechanics.

It starts from accumulated practical utility code originally used in WP-Kit. PHP is the first realization, not the definition of the model. Additional languages are introduced on demonstrated need. Native operations and established libraries take precedence over unnecessary reinvention.

## PHP preview

Five candidate classes: ArgsResolver, ArrayUtil, Value, ImageUtil, TemplateFormatter. PHP 8.1+. No WordPress or runtime package dependencies.

Version [0.1.0](https://github.com/Period-Labs/Prime-Kit/releases/tag/v0.1.0) is available from this repository; it is not on Packagist. Add the repository to your `composer.json` and pin the exact version:

```json
{
  "repositories": [
    { "type": "vcs", "url": "https://github.com/Period-Labs/Prime-Kit" }
  ],
  "require": { "period/prime-kit": "0.1.0" }
}
```

To run the tests and the example from a checkout:

```sh
composer install
composer test
php examples/operations.php
```

The example shows configuration composition, explicit null versus missing values, integer-zero preservation, image ratio and plain-text formatting. See [PHP candidate contracts](docs/php-realization-spec.md) before use. This is a pre-1.0 release: contracts may still change, and no cross-language conformance is claimed.

## Documentation

- [Core specification and philosophy](docs/prime-kit-spec.md)
- [Verification and acceptance](docs/prime-kit-test-plan.md)
- [Backlog](docs/prime-kit-backlog.md)
- [Agent instructions](AGENTS.md)

## Publication

Licensed under the [MIT License](LICENSE). Maintained by authorized collaborators; external contribution intake is not currently offered.
