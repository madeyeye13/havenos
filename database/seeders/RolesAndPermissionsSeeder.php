<?php

namespace Database\Seeders;

use App\Support\Enums\Permission;
use App\Support\Enums\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission as SpatiePermission;
use Spatie\Permission\Models\Role as SpatieRole;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->seedPermissions();
        $this->seedPlatformRoles();
        $this->seedTenantTemplateRoles();
    }

    private function seedPermissions(): void
    {
        // Permissions are global — no team context needed for creation
        app(PermissionRegistrar::class)->setPermissionsTeamId(null);

        $allPermissions = array_merge(
            Permission::allPlatformPermissions(),
            Permission::allTenantPermissions()
        );

        foreach ($allPermissions as $permission) {
            SpatiePermission::firstOrCreate([
                'name'       => $permission,
                'guard_name' => 'web',
            ]);
        }
    }

    private function seedPlatformRoles(): void
{
    app(PermissionRegistrar::class)->setPermissionsTeamId(
        PlatformAdminSeeder::PLATFORM_TEAM_ID
    );

    $platformRoles = [
        Role::PLATFORM_OWNER => Permission::allPlatformPermissions(),
        Role::PLATFORM_ADMIN => Permission::allPlatformPermissions(),
        Role::SUPPORT_STAFF  => [
            Permission::PLATFORM_TENANT_MANAGE,
            Permission::PLATFORM_SUPPORT_ACCESS,
            Permission::PLATFORM_SYSTEM_HEALTH,
        ],
        Role::BILLING_STAFF  => [
            Permission::PLATFORM_BILLING_VIEW,
            Permission::PLATFORM_PLAN_MANAGE,
        ],
    ];

    foreach ($platformRoles as $roleName => $permissions) {
        $role = SpatieRole::firstOrCreate([
            'name'       => $roleName,
            'guard_name' => 'web',
            'team_id'    => PlatformAdminSeeder::PLATFORM_TEAM_ID, // ← team_id not tenant_id
        ]);

        $role->syncPermissions($permissions);
    }
}

private function seedTenantTemplateRoles(): void
{
    app(PermissionRegistrar::class)->setPermissionsTeamId(null);

    foreach ($this->defaultTenantRolePermissions() as $roleName => $permissions) {
        $role = SpatieRole::firstOrCreate([
            'name'       => $roleName,
            'guard_name' => 'web',
            'team_id'    => null, // ← team_id not tenant_id
        ]);

        $role->syncPermissions($permissions);
    }
}

    private function defaultTenantRolePermissions(): array
    {
        return [
            Role::HQ_ADMIN => Permission::allTenantPermissions(),

            Role::REGIONAL_OVERSEER => [
                Permission::BRANCH_VIEW,
                Permission::MEMBER_VIEW, Permission::MEMBER_CREATE,
                Permission::MEMBER_EDIT, Permission::MEMBER_TRANSFER,
                Permission::MEMBER_EXPORT,
                Permission::DEPARTMENT_VIEW, Permission::DEPARTMENT_CREATE,
                Permission::DEPARTMENT_EDIT,
                Permission::ATTENDANCE_VIEW, Permission::ATTENDANCE_RECORD,
                Permission::ATTENDANCE_REPORT,
                Permission::FINANCE_VIEW, Permission::FINANCE_REPORT,
                Permission::FOLLOWUP_VIEW, Permission::FOLLOWUP_ASSIGN,
                Permission::FOLLOWUP_MANAGE,
                Permission::VISITOR_VIEW, Permission::VISITOR_CREATE,
                Permission::VISITOR_EDIT,
                Permission::COMMUNICATION_VIEW, Permission::COMMUNICATION_ANNOUNCE,
                Permission::EVENT_VIEW, Permission::EVENT_CREATE,
                Permission::EVENT_EDIT,
                Permission::REPORT_VIEW, Permission::REPORT_EXPORT,
                Permission::USER_VIEW,
            ],

            Role::BRANCH_PASTOR => [
                Permission::BRANCH_VIEW,
                Permission::MEMBER_VIEW, Permission::MEMBER_CREATE,
                Permission::MEMBER_EDIT, Permission::MEMBER_TRANSFER,
                Permission::DEPARTMENT_VIEW, Permission::DEPARTMENT_CREATE,
                Permission::DEPARTMENT_EDIT,
                Permission::ATTENDANCE_VIEW, Permission::ATTENDANCE_RECORD,
                Permission::ATTENDANCE_REPORT,
                Permission::FINANCE_VIEW, Permission::FINANCE_RECORD,
                Permission::FINANCE_REPORT,
                Permission::FOLLOWUP_VIEW, Permission::FOLLOWUP_ASSIGN,
                Permission::FOLLOWUP_MANAGE,
                Permission::VISITOR_VIEW, Permission::VISITOR_CREATE,
                Permission::VISITOR_EDIT,
                Permission::COMMUNICATION_VIEW, Permission::COMMUNICATION_ANNOUNCE,
                Permission::EVENT_VIEW, Permission::EVENT_CREATE,
                Permission::EVENT_EDIT,
                Permission::REPORT_VIEW,
                Permission::USER_VIEW,
            ],

            Role::FINANCE_OFFICER => [
                Permission::MEMBER_VIEW,
                Permission::FINANCE_VIEW, Permission::FINANCE_RECORD,
                Permission::FINANCE_EDIT, Permission::FINANCE_DELETE,
                Permission::FINANCE_REPORT, Permission::FINANCE_EXPORT,
                Permission::REPORT_VIEW, Permission::REPORT_EXPORT,
            ],

            Role::DEPARTMENT_LEADER => [
                Permission::MEMBER_VIEW, Permission::MEMBER_CREATE,
                Permission::MEMBER_EDIT,
                Permission::DEPARTMENT_VIEW,
                Permission::ATTENDANCE_VIEW, Permission::ATTENDANCE_RECORD,
                Permission::FOLLOWUP_VIEW, Permission::FOLLOWUP_ASSIGN,
                Permission::VISITOR_VIEW, Permission::VISITOR_CREATE,
                Permission::EVENT_VIEW, Permission::EVENT_CREATE,
                Permission::COMMUNICATION_VIEW,
            ],

            Role::FOLLOWUP_WORKER => [
                Permission::MEMBER_VIEW,
                Permission::VISITOR_VIEW, Permission::VISITOR_CREATE,
                Permission::VISITOR_EDIT,
                Permission::FOLLOWUP_VIEW, Permission::FOLLOWUP_ASSIGN,
                Permission::ATTENDANCE_VIEW,
            ],

            Role::MEMBER => [
                Permission::MEMBER_VIEW,
                Permission::ATTENDANCE_VIEW,
                Permission::EVENT_VIEW,
            ],
        ];
    }
}