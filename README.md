# Prime Kit

**Write less. Express more.**

Prime Kit is a language-independent collection of reusable software operations, designed to make code express intent rather than repeatedly describe implementation mechanics.

It starts from accumulated practical utility code originally used in WP-Kit. PHP is the first realization, not the definition of the model. Additional languages are introduced on demonstrated need. Native operations and established libraries take precedence over unnecessary reinvention.

## PHP preview

Five candidate classes: ArgsResolver, ArrayUtil, Value, ImageUtil, TemplateFormatter. PHP 8.1+. No WordPress or runtime package dependencies.

From a checkout of this development branch:

```sh
composer install
composer test
php examples/operations.php
```

The example shows configuration composition, explicit null versus missing values, integer-zero preservation, image ratio and plain-text formatting. See [PHP candidate contracts](docs/php-realization-spec.md) before use. No stable release or cross-language conformance claim yet; licensing and independent acceptance remain pending.

## Documentation

- [Core specification and philosophy](docs/prime-kit-spec.md)
- [Verification and acceptance](docs/prime-kit-test-plan.md)
- [Backlog](docs/prime-kit-backlog.md)
- [Agent instructions](AGENTS.md)

## Publication

Publicly readable; maintained by authorized collaborators. External contribution intake is not currently offered. Public visibility does not itself grant a software license.
