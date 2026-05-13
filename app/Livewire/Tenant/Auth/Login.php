<?php

// app/Livewire/Tenant/Auth/Login.php

namespace App\Livewire\Tenant\Auth;

use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.auth')]
#[Title('Sign in')]
class Login extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();

        $tenant = TenantContext::require();

        // Rate limiting — 5 attempts per minute scoped to email + IP
        $throttleKey = Str::lower($this->email) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('email', "Too many attempts. Try again in {$seconds} seconds.");
            return;
        }

        // Scope authentication to this tenant — users are unique per tenant+email
        if (! Auth::attempt([
            'email'     => $this->email,
            'password'  => $this->password,
            'tenant_id' => $tenant->id,
        ], $this->remember)) {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('email', 'These credentials do not match our records.');
            return;
        }

        $user = Auth::user();

        // Set Spatie team context to this tenant's UUID so
        // all permission checks throughout the session resolve correctly
        app(PermissionRegistrar::class)->setPermissionsTeamId($user->tenant_id);

        RateLimiter::clear($throttleKey);

        session()->regenerate();

        // If the tenant has not completed onboarding, send them there
        if (! $this->onboardingComplete($tenant)) {
            $this->redirect(route('tenant.onboarding.subscription'), navigate: true);
            return;
        }

        $this->redirect(route('tenant.dashboard'), navigate: true);
    }

    // Checks whether the tenant has an active subscription and at least one branch.
    // Both are required before the operational dashboard is accessible.
    private function onboardingComplete($tenant): bool
    {
        return $tenant->activeSubscription()->exists()
            && $tenant->branches()->exists();
    }

    public function render()
    {
        return view('livewire.tenant.auth.login');
    }
}