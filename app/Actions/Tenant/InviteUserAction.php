<?php

// app/Actions/Tenant/InviteUserAction.php

namespace App\Actions\Tenant;

use App\Models\Tenant\User;
use App\Notifications\Tenant\UserInvitedNotification;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

final class InviteUserAction
{
    public function execute(
        string $email,
        string $role,
        ?string $name = null,
        ?string $branchId = null,
    ): User {
        $tenant = TenantContext::require();

        // Generate a secure invitation token
        $token = Str::random(64);

        $user = User::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'email'     => $email,
            ],
            [
                'name'             => $name ?? '',
                'password'         => bcrypt(Str::random(32)), // placeholder until they accept
                'invitation_token' => $token,
            ]
        );

        // If user already exists but has not accepted, refresh their token
        if ($user->invitation_accepted_at === null) {
            $user->update(['invitation_token' => $token]);
        }

        // Assign the role scoped to this tenant
        app(PermissionRegistrar::class)->setPermissionsTeamId($tenant->id);
        $user->assignRole($role);

        // Send invitation email via queue
        $user->notify(new UserInvitedNotification($tenant, $token));

        return $user;
    }
}