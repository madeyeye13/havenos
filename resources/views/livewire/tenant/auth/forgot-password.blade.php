{{--
    resources/views/livewire/tenant/auth/forgot-password.blade.php
--}}

<div>
    <div class="mb-8">
        <a
            href="{{ route('tenant.auth.login') }}"
            wire:navigate
            class="inline-flex items-center gap-1.5 text-small mb-4"
            style="color: var(--color-text-muted);"
        >
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Back to sign in
        </a>

        <h1 class="text-h4 font-heading" style="color: var(--color-text-primary);">
            Reset your password
        </h1>
        <p class="text-small mt-1" style="color: var(--color-text-muted);">
            Enter your email and we will send you a reset link
        </p>
    </div>

    @if ($sent)
        {{-- Success state --}}
        <div class="alert alert-success" role="alert">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0 mt-0.5">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span style="color: var(--color-text-primary);">
                If that email is registered, a reset link is on its way.
                Check your inbox and spam folder.
            </span>
        </div>
    @else
        <form wire:submit="sendLink" novalidate>
            <div class="form-group mb-6">
                <label for="email" class="form-label">Email address</label>
                <input
                    wire:model="email"
                    type="email"
                    id="email"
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

            <button
                type="submit"
                class="btn btn-primary w-full"
                wire:loading.class="btn-loading"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Send reset link</span>
                <span wire:loading>Sending...</span>
            </button>
        </form>
    @endif
</div>