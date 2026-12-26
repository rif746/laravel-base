<?php

use App\Domains\System\Enums\SystemSettingKey;
use Tests\TestCase;

uses(TestCase::class);

test('it has correct input types', function () {
    expect(SystemSettingKey::WEB_LOGO->getSchema()->type->value)->toBe('file')
        ->and(SystemSettingKey::WEB_DESCRIPTION->getSchema()->type->value)->toBe('text_area')
        ->and(SystemSettingKey::WEB_NAME->getSchema()->type->value)->toBe('text_line');
});

test('it has correct defaults', function () {
    expect(SystemSettingKey::DEFAULT_LANGUAGE->getSchema()->default)->toBe('en')
        ->and(SystemSettingKey::TIMEZONE->getSchema()->default)->toBe('UTC')
        ->and(SystemSettingKey::WEB_NAME->getSchema()->default)->toBe('Acme Inc');
});

test('it has correct options for select fields', function () {
    expect(SystemSettingKey::DEFAULT_LANGUAGE->getSchema()->attributes['options'])->toHaveKeys(['en', 'id'])
        ->and(SystemSettingKey::TIMEZONE->getSchema()->attributes['options'])->toHaveKey('UTC');
});

test('it identifies images correctly', function () {
    expect(SystemSettingKey::WEB_LOGO->value)->toBe('web_logo')
        ->and(SystemSettingKey::WEB_FAVICON->value)->toBe('web_favicon')
        ->and(SystemSettingKey::WEB_NAME->value)->toBe('web_name');
});

test('it has optional file validation for images', function () {
    expect(SystemSettingKey::WEB_LOGO->getSchema()->rules)->toContain('file')
        ->toContain('nullable')
        ->not->toContain('required');
});
