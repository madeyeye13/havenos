<?php

// app/Actions/Platform/DeleteTenantAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Tenant;
use Illuminate\Support\Facades\DB;

final class DeleteTenantAction
{
    public function execute(Tenant $tenant): void
    {
        DB::transaction(function () use ($tenant) {
            // Soft delete — data is retained for 30 days before hard deletion
            // Hard deletion should be handled by a scheduled job in production
            $tenant->delete();
        });
    }
}