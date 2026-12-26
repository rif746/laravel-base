# Testing Guide

The project uses [Pest](https://pestphp.com) with Laravel's testing tools. Tests are grouped into Feature, Unit, and Architecture suites, configured in `phpunit.xml`.

## Running Tests

```bash
# Run all configured suites (also clears Laravel's config cache)
composer test

# Run one suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
php artisan test --testsuite=Architecture

# Run one file or filter by test name
php artisan test tests/Feature/Domains/Identity/Actions/AccessControl/CreateSystemRoleTest.php
php artisan test --filter="creates a system role"
```

## Test Suites and Setup

- `tests/Feature/` covers integrated application behavior, including domain actions and HTTP/DataTable adapters. In `tests/Pest.php`, this suite is bound to `Tests\TestCase` and uses `RefreshDatabase`.
- `tests/Unit/` covers focused behavior. It is not globally configured with the Laravel test case or `RefreshDatabase`; opt into the application or database setup only when the test needs it.
- `tests/Architecture/` contains Pest architecture rules and does not use the Feature suite's shared database setup.

Tests run with the environment configured in `phpunit.xml`: `APP_ENV=testing`, in-memory SQLite, array cache/session/mail, and a synchronous queue. Feature tests using `RefreshDatabase` start from a clean database state.

## Writing Tests

- Use Pest's `test()` or `it()` style; follow the convention in neighboring files. Existing tests commonly use `test()`.
- Place tests under the matching suite and mirror the source area where practical, such as `tests/Unit/Domains/...` or `tests/Feature/Domains/...`.
- Generate a Pest test with `php artisan make:test --pest ExampleTest`; add `--unit` for a unit test.
- Use model factories for database records and Laravel fakes (such as `Event::fake()`, `Queue::fake()`, or `Notification::fake()`) when asserting framework side effects.
- Prefer behavior-focused assertions and keep unit tests isolated from unnecessary framework or external-service setup.

Example:

```php
test('returns the expected value', function () {
    expect(1 + 1)->toBe(2);
});
```

## Architecture Rules

The current tests in `tests/Architecture/` enforce these constraints:

- Controllers must not use the Account, Identity, or System model classes directly.
- Domain actions may only be used by the listed delivery, listener, action, and integration layers; actions must not leak into domain models.
- The System domain must not depend on Identity, except for the specific listener, policy, and provider exclusions in the test.
- Debug calls such as `dd()`, `dump()`, and `var_dump()` must not remain in application code.

Update or add an architecture test when introducing a new architectural boundary; keep the documented rule aligned with the corresponding test.
