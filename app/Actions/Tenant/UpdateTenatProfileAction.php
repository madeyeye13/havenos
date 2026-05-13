<?php

// app/Actions/Tenant/UpdateTenantProfileAction.php

namespace App\Actions\Tenant;

use App\Models\Platform\Tenant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class UpdateTenantProfileAction
{
    public function execute(Tenant $tenant, array $data, ?UploadedFile $logo = null): Tenant
    {
        // Handle logo upload if provided
        if ($logo) {
            // Delete old logo if exists
            if ($tenant->logo) {
                Storage::disk('public')->delete($tenant->logo);
            }

            $path = $logo->store("tenants/{$tenant->id}/logos", 'public');
            $data['logo'] = $path;
        }

        $tenant->update($data);

        return $tenant->fresh();
    }
}