# Language & Localization Rules (Antigravity DDD)

## 1. Purpose
Keep all UI text, validation messages, enums, and widget labels localized across all supported locales (e.g., `en`, `id`). Never hardcode user-facing strings in Blade views, Livewire components, Enums, or Actions.

## 2. Where Translations Live & Naming Convention
Follow the domain-mirrored path pattern used in this codebase:
- **Domain Widgets / Views:** `lang/{locale}/domains/{domain}/{feature}.php`
  - *Example:* `__('domains/identity/widgets.user_activities.title')` maps to:
    `lang/en/domains/identity/widgets.php` → `['user_activities' => ['title' => '...']]`
- **Global / Shared UI:** `lang/{locale}/{group}.php` (e.g., `ui/menu.php`, `common.php`, `validation.php`, `auth.php`).
- **Dynamic Keys:** For dynamic suffixes like `$activity->event`, preserve the parent array structure:
  `__('domains/identity/widgets.user_activities.events.' . $activity->event)`

## 3. Mandatory Search-Before-Edit Workflow
Whenever you add, rename, or update UI text:
1. **Run `lang:check` first to inspect current gaps:**
   ```bash
   php artisan lang:check

## 4. Rules for Editing `lang/` Files
- **Nested associative arrays:** Keep keys `snake_case`, logically grouped by component/page/section.
- **No orphan keys:** If you rename or remove a translation key in a Blade/PHP file, search the entire repo for old usages before deleting it from `lang/`.
- **Preserve placeholders:** Keep Laravel placeholders (`:attribute`, `:count`, `:name`, etc.) identical across all locales.
- **Enum / Dynamic Text:** When updating `Enum` labels or `ResolveDynamicText` outputs, verify the corresponding key exists for every enum case.
- **Formatting:** Use 4-space indentation, UTF-8, LF line endings, and a trailing newline (per `.editorconfig`).

## 5. Verification Checklist
Before finishing a task involving `lang/` changes:
1. Run `php artisan test --filter=ViewLocalizationTest` (or `tests/Unit/UI/Localization/ViewLocalizationTest.php`) to verify localization integrity.
2. Confirm no hardcoded strings were left in modified Blade/Livewire files.
3. Confirm key parity across all locale files you touched.
