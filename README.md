# Prime Kit

**Write less. Express more.**

Prime Kit is a language-independent collection of reusable software operations, designed to make code express intent rather than repeatedly describe implementation mechanics.

It starts from accumulated practical utility code originally used in WP-Kit. PHP is the first realization, not the definition of the model. Additional languages are introduced on demonstrated need. Native operations and established libraries take precedence over unnecessary reinvention.

## PHP preview

Five candidate classes: ArgsResolver, ArrayUtil, Value, ImageUtil, TemplateFormatter. PHP 8.1+. No WordPress or runtime package dependencies.

Install version [0.1.0](https://github.com/Period-Labs/Prime-Kit/releases/tag/v0.1.0) from [Packagist](https://packagist.org/packages/period/prime-kit):

```sh
composer require period/prime-kit:0.1.0
```

Pin the exact version, because contracts may change before 1.0.

To run the tests and the example from a checkout:

```sh
composer install
composer test
php examples/operations.php
```

The example shows configuration composition, explicit null versus missing values, integer-zero preservation, image ratio and plain-text formatting. See [PHP candidate contracts](docs/php-realization-spec.md) before use. No cross-language conformance is claimed.

## Documentation

- [Core specification and philosophy](docs/prime-kit-spec.md)
- [Verification and acceptance](docs/prime-kit-test-plan.md)
- [Backlog](docs/prime-kit-backlog.md)
- [Agent instructions](AGENTS.md)

## Publication

Licensed under the [MIT License](LICENSE). Maintained by authorized collaborators; external contribution intake is not currently offered.
