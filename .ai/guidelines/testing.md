# Advanced Testing Rules & Patterns (Antigravity DDD)

## 1. Purpose

Isolate side effects, verify asynchronous workflows, and mock external dependencies in **Pest PHP** without hitting real queues, mailers, or third-party APIs. Use these patterns to keep both `tests/Unit/` and `tests/Feature/` fast, deterministic, and decoupled from external infrastructure.

## 2. Core Isolation Facades

Always fake framework side effects before triggering the action under test:

* **Events (`Event::fake()`):** Assert domain events are dispatched without running downstream listeners.


* **Queues (`Queue::fake()`):** Assert background jobs are pushed without executing them.


* **Notifications (`Notification::fake()`):** Assert notifications are sent to target users without delivering mail/messages.


* **External Integrations (`mock()` / `spy()`):** Bind mocks or spies for dependency-injected services and integration interfaces.



## 3. Advanced Testing Patterns

### Testing Events

Assert that domain events are dispatched during HTTP, Livewire, or Action execution:

```php
use App\Domains\Identity\Events\UserLoggedIn;
use Illuminate\Support\Facades\Event;

it('dispatches the user logged in event', function () {
    Event::fake();

    // Perform action
    $this->post('/login', [...]);

    Event::assertDispatched(UserLoggedIn::class);
});

```

### Testing Jobs

Assert that background jobs are queued properly:

```php
use App\Domains\System\Jobs\NotifyExportReady;
use Illuminate\Support\Facades\Queue;

it('queues the export notification job', function () {
    Queue::fake();

    // Perform action that triggers the job
    // ...

    Queue::assertPushed(NotifyExportReady::class);
});

```

### Testing Notifications

Assert that notifications are routed to the expected user(s):

```php
use App\Domains\Identity\Notifications\WelcomeNotification;
use Illuminate\Support\Facades\Notification;

it('sends a welcome notification', function () {
    Notification::fake();

    // Perform action
    // ...

    Notification::assertSentTo($user, WelcomeNotification::class);
});

```

### Mocking External Services

Use dependency injection and interfaces with `$this->mock()` or `spy()` for external API calls or services:

```php
use App\Domains\System\Integration\ExternalApiService;

it('uses the external api service', function () {
    $this->mock(ExternalApiService::class, function ($mock) {
        $mock->shouldReceive('call')
            ->once()
            ->andReturn(['status' => 'success']);
    });

    // Run code that uses ExternalApiService
});

```

## 4. Rules for Advanced Tests

* **Fake before acting:** Call `Event::fake()`, `Queue::fake()`, or `Notification::fake()` at the top of the test *before* executing the Action, request, or Livewire call.


* **Test behavior, not implementation:** Assert that the event was dispatched, job was pushed, or notification was sent—not internal helper call chains.


* **Use factories for actors/payloads:** Generate test models with Laravel factories instead of manual record creation.


* **Respect test environment defaults:** `phpunit.xml` already configures `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, `CACHE_STORE=array`, and in-memory SQLite (`:memory:`), so faking is specifically for assertions and preventing unintended side effects.


* **Formatting:** Use 4-space indentation, UTF-8, LF line endings, and a trailing newline (per `.editorconfig`).



## 5. Verification Checklist

Before finishing a task involving events, jobs, notifications, or external integrations:

1. Run the new/modified test file directly: `php artisan test tests/Feature/...` or `php artisan test --filter=...`.


2. Confirm no real external API calls, emails, or unmocked integrations execute during the test run.


3. Confirm `php artisan test --testsuite=Architecture` passes with no layer violations.


4. Run `composer test` to verify the full suite is green.
