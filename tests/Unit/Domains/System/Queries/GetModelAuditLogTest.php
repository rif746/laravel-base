<?php

use App\Domains\Identity\Models\User;
use App\Domains\System\Models\Audit;
use App\Domains\System\Queries\GetModelAuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('it returns audit logs for a model', function () {
    $user = User::factory()->createQuietly();
    $otherUser = User::factory()->createQuietly();

    $audit = Audit::create([
        'event' => 'updated',
        'auditable_type' => $user->getMorphClass(),
        'auditable_id' => $user->getKey(),
        'old_values' => ['name' => 'Old name'],
        'new_values' => ['name' => 'New name'],
    ]);
    Audit::create([
        'event' => 'updated',
        'auditable_type' => $otherUser->getMorphClass(),
        'auditable_id' => $otherUser->getKey(),
    ]);

    $query = new GetModelAuditLog;
    $result = $query->get($user);

    expect($result)->toHaveCount(1)
        ->and($result->first()->id)->toBe($audit->id);
});
