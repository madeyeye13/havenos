<?php

// app/Http/Middleware/ResolveTenant.php
namespace App\Http\Middleware;

use App\Models\Platform\TenantDomain;
use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): mixed
    {
        $host   = $request->getHost();
        $tenant = null;

        // ====================================================================
        // LOCAL DEVELOPMENT ONLY — REMOVE BEFORE DEPLOYING TO PRODUCTION
        // Lines: START to END of this block
        // Allows ?tenant=slug query parameter to resolve tenant on localhost
        // e.g. http://127.0.0.1:8000/login?tenant=the-sower-church
        // ====================================================================
        if (app()->environment('local') && $request->query('tenant')) {
            $tenant = \App\Models\Platform\Tenant::where('slug', $request->query('tenant'))
                ->where('status', '!=', 'suspended')
                ->first();
        }
        // ====================================================================
        // END LOCAL DEVELOPMENT BLOCK — REMOVE EVERYTHING ABOVE THIS LINE
        // (keep everything below)
        // ====================================================================

        // Resolve tenant from custom domain (e.g. portal.churchname.org)
        if (! $tenant) {
            $domain = TenantDomain::with('tenant')
                ->where('domain', $host)
                ->where('is_verified', true)
                ->first();

            if ($domain) {
                $tenant = $domain->tenant;
            }
        }

        // Resolve tenant from platform subdomain (e.g. churchslug.havenos.com)
        if (! $tenant) {
            $platformDomain = config('app.platform_domain', 'havenos.com');

            if (str_ends_with($host, '.' . $platformDomain)) {
                $slug   = str($host)->before('.' . $platformDomain)->toString();
                $tenant = \App\Models\Platform\Tenant::where('slug', $slug)
                    ->where('status', '!=', 'suspended')
                    ->first();
            }
        }

        if (empty($tenant)) {
            abort(404, 'Church not found.');
        }

        TenantContext::set($tenant);
        app()->instance(\App\Models\Platform\Tenant::class, $tenant);

        // Set Spatie team context to this tenant's UUID
        // so all permission checks resolve correctly for this tenant
        app(PermissionRegistrar::class)->setPermissionsTeamId($tenant->id);

        return $next($request);
    }
}