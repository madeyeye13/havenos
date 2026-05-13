<?php

// app/Livewire/Platform/Auth/Login.php

namespace App\Livewire\Platform\Auth;

use App\Models\Tenant\User;
use Database\Seeders\PlatformAdminSeeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.auth')]
#[Title('Platform login')]
class Login extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    // Tracks whether the form is currently submitting — used to show loading state
    public bool $processing = false;

    public function login(): void
    {
        $this->validate();

        // Rate limit login attempts — 5 attempts per minute per email+IP
        $throttleKey = Str::lower($this->email) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('email', "Too many login attempts. Please wait {$seconds} seconds.");
            return;
        }

        $this->processing = true;

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('email', 'These credentials do not match our records.');
            $this->processing = false;
            return;
        }

        $user = Auth::user();

        // Platform login is only for platform staff — reject anyone without the flag
        if (! $user->is_platform_user) {
            Auth::logout();
            $this->addError('email', 'This account does not have platform access.');
            $this->processing = false;
            return;
        }

        // Set the sentinel team context so platform role checks work correctly
        app(PermissionRegistrar::class)->setPermissionsTeamId(
            PlatformAdminSeeder::PLATFORM_TEAM_ID
        );

        RateLimiter::clear($throttleKey);

        session()->regenerate();

        $this->redirect(route('platform.dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.platform.auth.login');
    }
}