<?php

// app/Actions/Tenant/CreateTenantRoleAction.php
namespace App\Actions\Tenant;

use App\Support\Enums\Role;
use App\Support\Tenancy\TenantContext;
use Spatie\Permission\Models\Role as SpatieRole;

final class CreateTenantRoleAction
{
    public function execute(string $name, array $permissions = []): SpatieRole
    {
        $tenantId = TenantContext::id();

        // Prevent overwriting built-in role names
        if (Role::isBuiltIn($name)) {
            throw new \InvalidArgumentException(
                "Cannot create a role with the built-in name '{$name}'."
            );
        }

        setPermissionsTeamId($tenantId);

        $role = SpatieRole::create([
            'name'       => $name,
            'guard_name' => 'web',
            'team_id'    => $tenantId,
        ]);

        if (! empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        return $role;
    }
}