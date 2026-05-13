<?php

// app/Actions/Platform/CreateRoleAction.php
namespace App\Actions\Platform;

use Database\Seeders\PlatformAdminSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class CreateRoleAction
{
    public function execute(
        string $name,
        array $permissions = [],
        bool $isPlatformRole = false,
        ?string $tenantId = null
    ): Role {
        // Set the correct team context before any role work
        $teamId = $isPlatformRole
            ? PlatformAdminSeeder::PLATFORM_TEAM_ID
            : $tenantId;

        app(PermissionRegistrar::class)->setPermissionsTeamId($teamId);

        $role = Role::create([
            'name'       => $name,
            'guard_name' => 'web',
            'team_id'    => $teamId,
        ]);

        if (! empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $role;
    }
}