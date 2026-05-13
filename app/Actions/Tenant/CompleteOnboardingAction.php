<?php

// app/Actions/Tenant/CompleteOnboardingAction.php

namespace App\Actions\Tenant;

use App\Models\Platform\Tenant;

final class CompleteOnboardingAction
{
    public function execute(Tenant $tenant): Tenant
    {
        // Mark onboarding as complete in tenant settings
        // This flag is checked by the ValidateSubscription middleware
        // to decide whether to redirect to onboarding or the dashboard
        $tenant->update([
            'settings' => array_merge($tenant->settings ?? [], [
                'onboarding_completed' => true,
                'onboarding_completed_at' => now()->toISOString(),
            ]),
        ]);

        return $tenant->fresh();
    }
}