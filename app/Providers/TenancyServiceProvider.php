<?php

// app/Providers/TenancyServiceProvider.php
namespace App\Providers;

use App\Http\Middleware\ApplyTenantTheme;
use App\Http\Middleware\EnforcePlatformAccess;
use App\Http\Middleware\GateFeatureAccess;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\ScopeBranch;
use App\Http\Middleware\ValidateSubscription;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class TenancyServiceProvider extends ServiceProvider
{
    public function boot(Router $router): void
    {
        $router->aliasMiddleware('resolve.tenant',     ResolveTenant::class);
        $router->aliasMiddleware('subscription.valid', ValidateSubscription::class);
        $router->aliasMiddleware('feature',            GateFeatureAccess::class);
        $router->aliasMiddleware('scope.branch',       ScopeBranch::class);
        $router->aliasMiddleware('platform.access',    EnforcePlatformAccess::class);

        // Resolves the tenant's chosen palette and font, builds CSS token map,
        // caches it, and shares $tenantTheme with all views for layout injection
        $router->aliasMiddleware('tenant.theme',       ApplyTenantTheme::class);
    }
}