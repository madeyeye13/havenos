<?php

// app/Actions/Platform/UpdateTenantAction.php

namespace App\Actions\Platform;

use App\Data\TenantData;
use App\Models\Platform\Tenant;
use Illuminate\Support\Facades\DB;

final class UpdateTenantAction
{
    public function execute(Tenant $tenant, TenantData $data): Tenant
    {
        return DB::transaction(function () use ($tenant, $data) {

            $tenant->update([
                'name'     => $data->name,
                'slug'     => $data->slug,
                'email'    => $data->email,
                'country'  => $data->country,
                'currency' => $data->currency,
                'timezone' => $data->timezone,
            ]);

            return $tenant->fresh();
        });
    }
}