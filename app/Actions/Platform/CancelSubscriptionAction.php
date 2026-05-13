<?php

// app/Actions/Platform/CancelSubscriptionAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Subscription;

final class CancelSubscriptionAction
{
    public function execute(Subscription $subscription): Subscription
    {
        // Mark as cancelled — the tenant retains access until period end
        $subscription->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return $subscription->fresh();
    }
}