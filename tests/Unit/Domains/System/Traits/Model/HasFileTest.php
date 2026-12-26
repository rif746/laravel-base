<?php

namespace Tests\Unit\Domains\System\Traits\Model;

use App\Domains\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Tests\TestCase;

uses(TestCase::class);

test('it returns correct morph relation for single file', function () {
    $model = new User;

    expect($model->hasSingleFile('avatar'))->toBeInstanceOf(MorphOne::class);
});

test('it returns correct morph relation for multi file', function () {
    $model = new User;

    expect($model->hasMultiFile('documents'))->toBeInstanceOf(MorphMany::class);
});
