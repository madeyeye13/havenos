<?php

// app/Http/Middleware/ValidateSubscription.php

namespace App\Http\Middleware;

use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;

class ValidateSubscription
{
    public function handle(Request $request, Closure $next): mixed
    {
        $tenant = TenantContext::require();

        // Check if onboarding has been completed
        $onboardingComplete = $tenant->settings['onboarding_completed'] ?? false;

        if (! $onboardingComplete) {
            // Allow access to onboarding routes — prevent redirect loop
            if ($request->routeIs('tenant.onboarding.*')) {
                return $next($request);
            }

            // Redirect all other routes to onboarding
            if (! $tenant->activeSubscription()->exists()) {
                return redirect()->route('tenant.onboarding.subscription');
            }

            return redirect()->route('tenant.onboarding.setup');
        }

        // Onboarding complete — now check subscription is valid
        $subscription = $tenant->activeSubscription()->first();

        if (! $subscription || $subscription->isExpired()) {
            if ($request->routeIs('tenant.subscription.expired')) {
                return $next($request);
            }

            if ($request->expectsJson()) {
                return response()->json(['error' => 'subscription_expired'], 402);
            }

            return redirect()->route('tenant.subscription.expired');
        }

        return $next($request);
    }
}