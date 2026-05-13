{{--
    resources/views/livewire/platform/auth/login.blade.php

    Platform staff login form. Clean and minimal —
    this is an internal tool, not a marketing page.
--}}

<div>
    {{-- Page heading --}}
    <div class="mb-8">
        <h1 class="text-h4 font-heading" style="color: var(--color-text-primary);">
            Platform access
        </h1>
        <p class="text-small mt-1" style="color: var(--color-text-muted);">
            Sign in to the Haven platform dashboard
        </p>
    </div>

    {{-- Login form --}}
    <form wire:submit="login" novalidate>

        {{-- Email --}}
        <div class="form-group mb-4">
            <label for="email" class="form-label">
                Email address
            </label>
            <input
                wire:model="email"
                type="email"
                id="email"
                name="email"
                class="input @error('email') input-error @enderror"
                placeholder="you@havenapp.com"
                autocomplete="email"
                autofocus
                required
                style="font-size: 13px;"
            />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group mb-4">
            <label for="password" class="form-label">
                Password
            </label>
            <input
                wire:model="password"
                type="password"
                id="password"
                name="password"
                class="input @error('password') input-error @enderror"
                placeholder="••••••••"
                autocomplete="current-password"
                required
                style="font-size: 13px;"
            />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="flex items-center justify-between mb-6">
            <label class="checkbox-wrapper text-small" style="color: var(--color-text-secondary);">
                <input
                    wire:model="remember"
                    type="checkbox"
                    class="checkbox"
                />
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

    {{-- Environment badge — only visible in non-production --}}
    @if (app()->environment('local', 'staging'))
        <p class="text-center mt-6" style="color: var(--color-text-muted); font-size: 11px;">
            {{ strtoupper(app()->environment()) }} environment
        </p>
    @endif
</div>