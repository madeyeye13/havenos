<?php

// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Roles and permissions must run before anything that assigns roles
            RolesAndPermissionsSeeder::class,

            // Plans and features before the platform admin
            // because the admin listener assigns a trial plan on tenant creation
            PlansAndFeaturesSeeder::class,

            // Theme palettes, tokens, and font pairings
            ThemeSeeder::class,

            // Platform superadmin user — runs last so all supporting data exists
            PlatformAdminSeeder::class,
        ]);
    }
}