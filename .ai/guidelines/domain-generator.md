# Action, Event, and Listener Generator Guidelines (Antigravity DDD)

## 1. Always Use `domain:make` First
Never manually scaffold domain classes from scratch when a project stub exists. Use the custom Artisan generator and its stubs under `app/Console/stubs/domain-make/`:
- `action.stub` → `app/Domains/{Domain}/Actions/{Subdomain}/{ActionName}.php`
- `event.stub` → `app/Domains/{Domain}/Events/{Subdomain}/{EventName}.php`
- `listener.stub` → `app/Domains/{Domain}/Listeners/{ListenerName}.php` (or `{Subdomain}/{ListenerName}.php`)

Before generating, search the target domain folder (`app/Domains/{Domain}/`) to match existing subfolder naming, namespaces, and verb conventions (e.g., `CreateSystemRole`, `UpdateProfile`, `AuthenticateUser`, `SyncImportedUserProfile`).

## 2. Actions
- **Purpose:** Encapsulate a single business mutation or use case inside a domain.
- **Boundary Rules:**
  - Actions live strictly in `app/Domains/{Domain}/Actions/{Subdomain}/`.
  - **NEVER** import anything from `App\Http\*`, `Livewire\*`, or UI layers (enforced by `tests/Architecture/LayerTest.php` and `BoundariesTest.php`).
- **Inputs & Outputs:**
  - Prefer typed DTOs (e.g., `UpdateProfileDTO`) for multi-field inputs instead of raw request arrays.
  - Keep method signatures strictly typed with explicit return types.
- **Side Effects:**
  - Dispatch Domain **Events** after successful state mutations rather than calling other domains' Actions or Listeners directly.
- **Naming:** Verb + Noun (`CreateSystemRole`, `UpdateUserRole`, `RemoveSystemRole`, `IssueApiToken`).

## 3. Events
- **Purpose:** Represent a past-tense domain fact that has already happened.
- **Location:** `app/Domains/{Domain}/Events/{Subdomain}/{EventName}.php` (or `Events/{EventName}.php`).
- **Rules:**
  - Name events in **past tense** (e.g., `UserLoggedIn`, `ProfileUpdated`, `RoleCreated`).
  - Keep payloads minimal and serializable (models or scalar IDs/DTOs) so queued listeners remain safe.
  - Never put business logic inside an Event class.

## 4. Listeners
- **Purpose:** React to Domain Events—especially for **cross-domain coordination** (e.g., `Account\Listeners\SyncImportedUserProfile` listening to an Identity/System import event) or async side effects (notifications, mail, exports).
- **Location:** `app/Domains/{Domain}/Listeners/{ListenerName}.php`.
- **Rules:**
  - Keep listeners thin: delegate actual state changes to a Domain **Action**.
  - Do not couple listeners directly to HTTP requests or Livewire components.
  - Ensure any newly created listener is registered or auto-discovered in the domain's `{Domain}ServiceProvider` (e.g., `AccountServiceProvider`).

## 5. Mandatory Tests
Every generated Action, Event, or Listener must have a corresponding Pest test mirroring the `app/` path:
- **Action tests:**
  - `tests/Feature/Domains/{Domain}/Actions/{Subdomain}/{ActionName}Test.php` (for DB/integration behavior)
  - OR `tests/Unit/Domains/{Domain}/Actions/{Subdomain}/{ActionName}Test.php` (for fast isolated unit logic)
- **Listener tests:**
  - `tests/Unit/Domains/{Domain}/Listeners/{ListenerName}Test.php`
- **Event assertions:** Use `Event::fake()` and `Event::assertDispatched(EventClass::class)` in the Action test.

## 6. Verification Checklist
After generating or editing Actions, Events, or Listeners:
1. Run `php artisan test --testsuite=Architecture` to verify `LayerTest`, `BoundariesTest`, and `StrictnessTest` pass.
2. Run the new Pest test file directly (e.g., `php artisan test tests/Feature/Domains/...`).
3. Verify no `dd()` or `dump()` calls were left behind.
