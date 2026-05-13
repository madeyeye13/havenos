{{--
    resources/views/livewire/tenant/auth/login.blade.php

    Church member/admin login. Tenant name is shown so the user
    knows they are logging into the right church account.
--}}

@php
    $tenant = \App\Support\Tenancy\TenantContext::get();
@endphp

<div>
    {{-- Church name heading --}}
    <div class="mb-8">
        @if ($tenant?->logo)
            <img
                src="{{ $tenant->logo }}"
                alt="{{ $tenant->name }} logo"
                class="h-10 mb-4 object-contain"
            />
        @endif

        <h1 class="text-h4 font-heading" style="color: var(--color-text-primary);">
            Welcome back
        </h1>
        <p class="text-small mt-1" style="color: var(--color-text-muted);">
            Sign in to
            <span class="font-medium" style="color: var(--color-text-secondary);">
                {{ $tenant?->name ?? 'your church' }}
            </span>
        </p>
    </div>

    {{-- Login form --}}
    <form wire:submit="login" novalidate>

        {{-- Email --}}
        <div class="form-group mb-4">
            <label for="email" class="form-label">Email address</label>
            <input
                wire:model="email"
                type="email"
                id="email"
                name="email"
                class="input @error('email') input-error @enderror"
                placeholder="your@email.com"
                autocomplete="email"
                autofocus
                required
            />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group mb-4">
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="form-label">Password</label>
                <a
                    href="{{ route('tenant.auth.forgot') }}"
                    wire:navigate
                    class="text-xs"
                    style="color: var(--color-primary);"
                >
                    Forgot password?
                </a>
            </div>
            <input
                wire:model="password"
                type="password"
                id="password"
                name="password"
                class="input @error('password') input-error @enderror"
                placeholder="••••••••"
                autocomplete="current-password"
                required
            />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="mb-6">
            <label class="checkbox-wrapper text-small" style="color: var(--color-text-secondary);">
                <input wire:model="remember" type="checkbox" class="checkbox" />
                Keep me signed in
            </label>
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="btn btn-primary w-full"
            wire:loading.class="btn-loading"
            wire:loading.attr="disabled"
        >
            <span wire:loading.remove>Sign in</span>
            <span wire:loading>Signing in...</span>
        </button>

    </form>
</div>