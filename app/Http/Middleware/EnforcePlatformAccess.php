<?php

// app/Http/Middleware/EnforcePlatformAccess.php
namespace App\Http\Middleware;

use Closure;
use Database\Seeders\PlatformAdminSeeder;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;

class EnforcePlatformAccess
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (! $user || ! $user->is_platform_user) {
            abort(403, 'Platform access denied.');
        }

        // Set sentinel before checking platform roles
        app(PermissionRegistrar::class)->setPermissionsTeamId(
            PlatformAdminSeeder::PLATFORM_TEAM_ID
        );

        if (! $user->hasAnyRole([
            \App\Support\Enums\Role::PLATFORM_OWNER,
            \App\Support\Enums\Role::PLATFORM_ADMIN,
            \App\Support\Enums\Role::SUPPORT_STAFF,
            \App\Support\Enums\Role::BILLING_STAFF,
        ])) {
            abort(403, 'Insufficient platform privileges.');
        }

        return $next($request);
    }
}