<?php

// app/Actions/Platform/ChangeTenantPlanAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Plan;
use App\Models\Platform\Subscription;
use App\Models\Platform\Tenant;
use Illuminate\Support\Facades\DB;

final class ChangeTenantPlanAction
{
    public function execute(Tenant $tenant, Plan $newPlan, string $billingCycle = 'monthly'): Subscription
    {
        return DB::transaction(function () use ($tenant, $newPlan, $billingCycle) {

            // Cancel the current active subscription if one exists
            $tenant->subscriptions()
                ->where('status', 'active')
                ->update([
                    'status'       => 'cancelled',
                    'cancelled_at' => now(),
                ]);

            // Create the new subscription
            return $tenant->subscriptions()->create([
                'plan_id'              => $newPlan->id,
                'status'               => 'active',
                'billing_cycle'        => $billingCycle,
                'current_period_start' => now(),
                'current_period_end'   => $billingCycle === 'yearly'
                    ? now()->addYear()
                    : now()->addMonth(),
            ]);
        });
    }
}