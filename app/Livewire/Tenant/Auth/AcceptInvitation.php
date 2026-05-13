<?php

// app/Livewire/Tenant/Auth/AcceptInvitation.php

namespace App\Livewire\Tenant\Auth;

use App\Models\Tenant\User;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.auth')]
#[Title('Accept invitation')]
class AcceptInvitation extends Component
{
    public string $token = '';

    // The invited user resolved from the token
    public ?User $invitedUser = null;

    #[Validate('required|min:8|same:passwordConfirmation')]
    public string $password = '';

    #[Validate('required')]
    public string $passwordConfirmation = '';

    public bool $invalidToken = false;

    public function mount(string $token): void
    {
        $this->token = $token;

        $tenant = TenantContext::require();

        // Look up the user by their invitation token scoped to this tenant
        $this->invitedUser = User::where('invitation_token', $token)
            ->where('tenant_id', $tenant->id)
            ->whereNull('invitation_accepted_at')
            ->first();

        if (! $this->invitedUser) {
            $this->invalidToken = true;
        }
    }

    public function accept(): void
    {
        if ($this->invalidToken || ! $this->invitedUser) {
            return;
        }

        $this->validate();

        // Set the password and mark the invitation as accepted
        $this->invitedUser->update([
            'password'               => Hash::make($this->password),
            'invitation_accepted_at' => now(),
            'invitation_token'       => null,
        ]);

        // Sign the user in automatically after accepting
        Auth::login($this->invitedUser);

        // Set Spatie team context for this tenant
        app(PermissionRegistrar::class)->setPermissionsTeamId(
            $this->invitedUser->tenant_id
        );

        session()->regenerate();

        $this->redirect(route('tenant.dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.tenant.auth.accept-invitation');
    }
}