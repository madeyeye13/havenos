<?php

// app/Http/Middleware/GateFeatureAccess.php
namespace App\Http\Middleware;

use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;

class GateFeatureAccess
{
    public function handle(Request $request, Closure $next, string $feature): mixed
    {
        $tenant = TenantContext::require();

        if (! $tenant->hasFeature($feature)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'feature_not_available'], 403);
            }
            return redirect()->route('tenant.upgrade');
        }

        return $next($request);
    }
}