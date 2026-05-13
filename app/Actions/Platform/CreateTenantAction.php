<?php

// app/Actions/Platform/CreateTenantAction.php
namespace App\Actions\Platform;

use App\Data\TenantData;
use App\Events\Platform\TenantCreated;
use App\Models\Platform\Tenant;
use App\Models\Platform\TenantDomain;
use Illuminate\Support\Facades\DB;

final class CreateTenantAction
{
    public function execute(TenantData $data): Tenant
    {
        return DB::transaction(function () use ($data) {
            $tenant = Tenant::create([
                'name'     => $data->name,
                'slug'     => $data->slug,
                'email'    => $data->email,
                'country'  => $data->country,
                'currency' => $data->currency,
                'timezone' => $data->timezone,
                'status'   => 'trial',
                'trial_ends_at' => now()->addDays(30),
            ]);

            // Auto-create primary subdomain
            TenantDomain::create([
                'tenant_id'   => $tenant->id,
                'domain'      => $data->slug . '.' . config('app.platform_domain'),
                'type'        => 'subdomain',
                'is_primary'  => true,
                'is_verified' => true, // subdomains are auto-verified
                'ssl_active'  => true,
            ]);

            event(new TenantCreated($tenant));

            return $tenant;
        });
    }
}