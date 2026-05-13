<?php

// app/Actions/Platform/ActivateTenantAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Tenant;

final class ActivateTenantAction
{
    public function execute(Tenant $tenant): Tenant
    {
        $settings = $tenant->settings ?? [];

        // Remove suspension metadata when reactivating
        unset($settings['suspension_reason'], $settings['suspended_at']);

        $tenant->update([
            'status'   => 'active',
            'settings' => $settings,
        ]);

        return $tenant->fresh();
    }
}