# Prime Kit

**Write less. Express more.**

Prime Kit is a set of general-purpose tools for writing code that states its intent instead of repeating mechanics. It depends on no framework and no particular application.

It belongs to no single language. Each operation is to be defined by its intent and by cases that every language answers the same way.

| Language | Status |
|---|---|
| PHP | Published as 0.1.0, a preview from before the shared cases |
| Python | In this repository, not published |
| JavaScript | In this repository, not published |

Three operations are shared by the three languages so far. They are not part of 0.1.0:

```php
Value::whenEmpty($name, 'Guest');                  // 0, false and " " are kept
Settings::compose($shop, $practitioner, $today);   // later layers win; null means "not written"
Template::fill('Dear {{name}}', ['name' => $n]);  // a missing value is an error; HTML is not escaped
```

Prime Kit is a Kit, not a [Core](https://github.com/Period-Labs/Core-Standard). A project is free not to use it, and nothing disagrees if it does not. Where a language or an established library already does the job, use that.

Prime Kit began as a general-purpose function library. The current PHP code was taken from the copy kept in WP-Kit, a WordPress library and one of its users.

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

- [Specification and philosophy](docs/prime-kit-spec.md)
- [Shared operations](docs/shared-operations-spec.md) and their [cases](cases/)
- [Why it is a Kit, and why three languages](docs/2026-12-25-prime-kit-identity-decision.md)
- [Verification and acceptance](docs/prime-kit-test-plan.md)
- [Backlog](docs/prime-kit-backlog.md)
- [Agent instructions](AGENTS.md)

## Publication

Licensed under the [MIT License](LICENSE). Maintained by authorized collaborators; external contribution intake is not currently offered.
