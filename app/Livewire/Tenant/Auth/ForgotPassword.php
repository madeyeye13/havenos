<?php

// app/Livewire/Tenant/Auth/ForgotPassword.php

namespace App\Livewire\Tenant\Auth;

use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Reset password')]
class ForgotPassword extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    // Whether the reset link has been sent — controls the success state
    public bool $sent = false;

    public function sendLink(): void
    {
        $this->validate();

        $tenant = TenantContext::require();

        // Laravel's password broker scoped to the tenant's user guard
        $status = Password::sendResetLink([
            'email'     => $this->email,
            'tenant_id' => $tenant->id,
        ]);

        // Always show the success message regardless of whether the email exists.
        // This prevents user enumeration — attackers cannot tell if an
        // email address is registered by watching the response.
        $this->sent = true;
        $this->email = '';
    }

    public function render()
    {
        return view('livewire.tenant.auth.forgot-password');
    }
}