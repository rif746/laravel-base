<?php

namespace Tests\Unit\UI\Enums;

use App\UI\Enums\InputType;
use Tests\TestCase;

uses(TestCase::class);

test('it returns correct component for each input type', function () {
    expect(InputType::TEXT_AREA->component())->toBe('form.textarea')
        ->and(InputType::SELECT->component())->toBe('form.select')
        ->and(InputType::FILE->component())->toBe('filepond::upload')
        ->and(InputType::CHECKBOX->component())->toBe('form.checkbox')
        ->and(InputType::NUMBER->component())->toBe('form.input')
        ->and(InputType::TEXT_LINE->component())->toBe('form.input');
});

test('it has correct labels', function () {
    expect(InputType::NUMBER->label())->toBe(__('ui/enum.input_type.number'))
        ->and(InputType::TEXT_LINE->label())->toBe(__('ui/enum.input_type.text_line'))
        ->and(InputType::TEXT_AREA->label())->toBe(__('ui/enum.input_type.text_area'));
});
