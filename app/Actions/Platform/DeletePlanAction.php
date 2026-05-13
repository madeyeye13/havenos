<?php

// app/Actions/Platform/DeletePlanAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Plan;
use Illuminate\Validation\ValidationException;

final class DeletePlanAction
{
    public function execute(Plan $plan): void
    {
        // Prevent deleting a plan that has active subscriptions
        $activeCount = $plan->subscriptions()->where('status', 'active')->count();

        if ($activeCount > 0) {
            throw ValidationException::withMessages([
                'plan' => "This plan has {$activeCount} active subscription(s) and cannot be deleted. Deactivate it instead.",
            ]);
        }

        $plan->delete();
    }
}