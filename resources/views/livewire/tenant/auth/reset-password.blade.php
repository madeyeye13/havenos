{{--
    resources/views/livewire/tenant/auth/reset-password.blade.php
--}}

<div>
    <div class="mb-8">
        <h1 class="text-h4 font-heading" style="color: var(--color-text-primary);">
            Set a new password
        </h1>
        <p class="text-small mt-1" style="color: var(--color-text-muted);">
            Choose a strong password — at least 8 characters
        </p>
    </div>

    {{-- wire:submit now points to resetPassword instead of reset --}}
    <form wire:submit="resetPassword" novalidate>

        <div class="form-group mb-4">
            <label for="email" class="form-label">Email address</label>
            <input
                wire:model="email"
                type="email"
                id="email"
                class="input"
                readonly
                style="background-color: var(--color-surface-raised); cursor: not-allowed;"
            />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="password" class="form-label">New password</label>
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
            <span wire:loading.remove>Reset password</span>
            <span wire:loading>Resetting...</span>
        </button>

    </form>
</div>