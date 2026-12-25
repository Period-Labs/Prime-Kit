# Prime Kit

**Write less. Express more.**

Prime Kit is a set of general-purpose tools for writing code that states its intent instead of repeating mechanics. It depends on no framework and no particular application.

It belongs to no single language. Each operation is to be defined by its intent and by cases that every language answers the same way.

| Language | Status |
|---|---|
| PHP | Published as 0.1.0, a preview from before the shared cases |
| Python | In this repository, not published |
| JavaScript | In this repository, not published |

Two operations are shared by the three languages so far. They are not part of 0.1.0:

```php
Value::whenEmpty($name, 'Guest');                  // 0, false and " " are kept
Settings::compose($shop, $practitioner, $today);   // later layers win; null means "not written"
```

Prime Kit is a Kit, not a [Core](https://github.com/Period-Labs/Core-Standard). A project is free not to use it, and nothing disagrees if it does not. Where a language or an established library already does the job, use that.

Prime Kit began as a general-purpose function library. The current PHP code was taken from the copy kept in WP-Kit, a WordPress library and one of its users.

## Install

Run these in the folder of your own project, which already has its `composer.json` or `package.json`. Without one, Composer and npm may use the one in a parent folder. For Python, use a virtual environment.

| | Command |
|---|---|
| PHP 8.1+, published | `composer require period/prime-kit:0.1.0` |
| Python 3.10+, from GitHub | `python -m pip install "prime-kit @ git+https://github.com/Period-Labs/Prime-Kit.git#subdirectory=python"` |
| JavaScript, from GitHub | `npm install github:Period-Labs/Prime-Kit` |

```python
from prime_kit import compose_settings, when_empty
```

```js
import {composeSettings, whenEmpty} from '@period-labs/prime-kit';
```

The commands from GitHub install the current `main`, which changes and has not been released. To stay on one state, name a commit: `...Prime-Kit.git@<commit>#subdirectory=python` for pip, and `github:Period-Labs/Prime-Kit#<commit>` for npm.

The shared operations are not in PHP 0.1.0. To try them in PHP before the next release:

```sh
composer config repositories.prime-kit vcs https://github.com/Period-Labs/Prime-Kit
composer require period/prime-kit:dev-main
```

Pin exact versions, because contracts may change before 1.0.

## PHP 0.1.0

Five candidate classes: ArgsResolver, ArrayUtil, Value, ImageUtil, TemplateFormatter. No WordPress or runtime package dependencies. See [PHP candidate contracts](docs/php-realization-spec.md) before use.

## Tests

```sh
composer install && composer test && php examples/operations.php
npm test
(cd python && python -m unittest discover -s tests)
```

## Documentation

- [Specification and philosophy](docs/prime-kit-spec.md)
- [Shared operations](docs/shared-operations-spec.md) and their [cases](cases/)
- [Why it is a Kit, and why three languages](docs/2026-12-25-prime-kit-identity-decision.md)
- [Verification and acceptance](docs/prime-kit-test-plan.md)
- [Backlog](docs/prime-kit-backlog.md)
- [Agent instructions](AGENTS.md)

## Publication

Licensed under the [MIT License](LICENSE). Maintained by authorized collaborators; external contribution intake is not currently offered.
