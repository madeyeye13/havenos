{{--
    resources/views/livewire/tenant/auth/accept-invitation.blade.php
--}}

<div>
    @if ($invalidToken)
        {{-- Invalid or already-used token --}}
        <div class="text-center">
            <div class="mb-4 flex justify-center">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="color: var(--color-danger);">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <h1 class="text-h4 font-heading mb-2" style="color: var(--color-text-primary);">
                Invalid invitation
            </h1>
            <p class="text-small" style="color: var(--color-text-muted);">
                This invitation link has expired or has already been used.
                Contact your church administrator for a new one.
            </p>
        </div>

    @else
        <div class="mb-8">
            <h1 class="text-h4 font-heading" style="color: var(--color-text-primary);">
                You have been invited
            </h1>
            <p class="text-small mt-1" style="color: var(--color-text-muted);">
                Set a password for
                <span class="font-medium" style="color: var(--color-text-secondary);">
                    {{ $invitedUser?->email }}
                </span>
                to get started
            </p>
        </div>

        <form wire:submit="accept" novalidate>

            <div class="form-group mb-4">
                <label for="password" class="form-label">Create password</label>
                <input
                    wire:model="password"
                    type="password"
                    id="password"
                    class="input @error('password') input-error @enderror"
                    placeholder="Min. 8 characters"
                    autocomplete="new-password"
                    autofocus
                    required
                />
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group mb-6">
                <label for="passwordConfirmation" class="form-label">Confirm password</label>
                <input
                    wire:model="passwordConfirmation"
                    type="password"
                    id="passwordConfirmation"
                    class="input @error('passwordConfirmation') input-error @enderror"
                    placeholder="Repeat your password"
                    autocomplete="new-password"
                    required
                />
                @error('passwordConfirmation')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="btn btn-primary w-full"
                wire:loading.class="btn-loading"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Accept invitation</span>
                <span wire:loading>Setting up your account...</span>
            </button>

        </form>
    @endif
</div>