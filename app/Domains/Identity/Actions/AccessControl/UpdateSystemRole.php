<?php

namespace App\Domains\Identity\Actions\AccessControl;

use App\Domains\Identity\DTOs\AccessControl\UpdateRoleDTO;
use App\Domains\System\Models\Audit;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Contracts\Role;
use Throwable;

class UpdateSystemRole
{
    /**
     * @throws Throwable
     */
    public function execute(Role $role, UpdateRoleDTO $dto): bool
    {
        $oldPermissions = $role->permissions->pluck('name')->toArray();
        DB::transaction(function () use ($role, $dto) {
            $role->syncPermissions($dto->permissions);
        });

        $role->load('permissions');
        $newPermissions = $role->permissions->pluck('name')->toArray();

        if ($newPermissions !== $oldPermissions) {
            Audit::create([
                'user_type' => auth()->check() ? get_class(auth()->user()) : null,
                'user_id' => auth()->id(),
                'event' => 'permissions_synced',
                'auditable_type' => $role->getMorphClass(),
                'auditable_id' => $role->getKey(),
                'old_values' => ['permissions' => implode(', ', $oldPermissions)],
                'new_values' => ['permissions' => implode(', ', $newPermissions)],
                'url' => request()->fullUrl(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return true;
    }
}
