<?php

// app/Actions/Platform/SuspendTenantAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Tenant;
use App\Events\Platform\TenantSuspended;

final class SuspendTenantAction
{
    public function execute(Tenant $tenant, string $reason = ''): Tenant
    {
        // Prevent suspending an already suspended tenant
        if ($tenant->status === 'suspended') {
            return $tenant;
        }

        $tenant->update([
            'status' => 'suspended',
            // Store the reason in settings so it can be shown to the tenant
            'settings' => array_merge($tenant->settings ?? [], [
                'suspension_reason' => $reason,
                'suspended_at'      => now()->toISOString(),
            ]),
        ]);

        event(new TenantSuspended($tenant));

        return $tenant->fresh();
    }
}