<?php

// database/seeders/PlatformAdminSeeder.php
namespace Database\Seeders;

use App\Models\Tenant\User;
use App\Support\Enums\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PlatformAdminSeeder extends Seeder
{
    /**
     * A fixed sentinel UUID that represents the platform itself.
     * This is not a real tenant — it's a stable identifier used to
     * scope platform-level roles in Spatie's teams system.
     */
    public const PLATFORM_TEAM_ID = '00000000-0000-0000-0000-000000000001';

    public function run(): void
    {
        // Set the team context to the platform sentinel BEFORE any role work.
        // This satisfies Spatie's teams requirement without tying the role
        // to a real tenant row.
        app(PermissionRegistrar::class)->setPermissionsTeamId(self::PLATFORM_TEAM_ID);

        $admin = User::firstOrCreate(
            ['email' => 'admin@havenapp.com'],
            [
                'name'             => 'Bezalel Koncept',
                'password'         => bcrypt('Qwertyuiop123*'),
                'is_platform_user' => true,
                'tenant_id'        => null, // platform users have no tenant
            ]
        );

        $admin->assignRole(Role::PLATFORM_OWNER);
    }
}