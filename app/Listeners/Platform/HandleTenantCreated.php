<?php

// app/Listeners/Platform/HandleTenantCreated.php
namespace App\Listeners\Platform;

use App\Events\Platform\TenantCreated;
use App\Models\Platform\Plan;
use App\Notifications\Platform\TenantWelcomeNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Spatie\Permission\Models\Role as SpatieRole;
use Spatie\Permission\PermissionRegistrar;

class HandleTenantCreated implements ShouldQueue
{
    use \Illuminate\Queue\InteractsWithQueue;

    public string $queue   = 'notifications';
    public int    $tries   = 3;
    public int    $timeout = 60;
    public int    $backoff  = 30;

    public function handle(TenantCreated $event): void
    {
        $tenant = $event->tenant;

        // 1. Assign trial plan
        $trialPlan = Plan::where('slug', 'trial')->first();

        if ($trialPlan) {
            $tenant->subscriptions()->create([
                'plan_id'              => $trialPlan->id,
                'status'               => 'active',
                'billing_cycle'        => 'monthly',
                'current_period_start' => now(),
                'current_period_end'   => now()->addDays(30),
            ]);
        }

        // 2. Clone default tenant roles into this tenant's scope
        $this->provisionTenantRoles($tenant->id);

        // 3. Welcome notification
        $tenant->notify(new TenantWelcomeNotification($tenant));
    }

    private function provisionTenantRoles(string $tenantId): void
    {
        // Read template roles from null team
        app(PermissionRegistrar::class)->setPermissionsTeamId(null);

        $templateRoles = SpatieRole::where('team_id', null)
        ->whereNotIn('name', [
            \App\Support\Enums\Role::PLATFORM_OWNER,
            \App\Support\Enums\Role::PLATFORM_ADMIN,
            \App\Support\Enums\Role::SUPPORT_STAFF,
            \App\Support\Enums\Role::BILLING_STAFF,
        ])
        ->get();

        // Write roles under tenant UUID
        app(PermissionRegistrar::class)->setPermissionsTeamId($tenantId);

        foreach ($templateRoles as $template) {
            $role = SpatieRole::firstOrCreate([
                'name'       => $template->name,
                'guard_name' => 'web',
                'team_id'    => $tenantId, // ← team_id not tenant_id
            ]);

            $role->syncPermissions(
                $template->permissions->pluck('name')->toArray()
            );
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}