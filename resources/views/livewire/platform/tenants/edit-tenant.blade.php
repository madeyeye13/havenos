{{--
    resources/views/livewire/platform/tenants/edit-tenant.blade.php
--}}

<div>
    <div class="page-header flex items-center gap-4">
        <a href="{{ route('platform.tenants.show', $tenant) }}" wire:navigate class="btn-icon" aria-label="Back to church">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <div>
            <h1 class="page-title">Edit church</h1>
            <p class="page-subtitle">{{ $tenant->name }}</p>
        </div>
    </div>

    <div style="max-width: 640px;">
        <form wire:submit="save" novalidate>

            <div class="card mb-6">
                <h2 class="text-h4 font-heading mb-6" style="color: var(--color-text-primary);">Church details</h2>

                <div class="form-group mb-4">
                    <label for="name" class="form-label">Church name <span style="color: var(--color-danger);">*</span></label>
                    <input wire:model="name" type="text" id="name" class="input @error('name') input-error @enderror" required />
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="slug" class="form-label">URL slug <span style="color: var(--color-danger);">*</span></label>
                    <div class="flex items-center" style="gap: 0;">
                        <span class="input flex-shrink-0 flex items-center" style="width: auto; border-right: none; border-radius: 5px 0 0 5px; background: var(--color-surface-raised); color: var(--color-text-muted); font-size: 13px; padding: 0 12px; white-space: nowrap; cursor: default;" aria-hidden="true">
                            havenos.com/
                        </span>
                        <input wire:model="slug" type="text" id="slug" class="input @error('slug') input-error @enderror" style="border-radius: 0 5px 5px 0; flex: 1;" required />
                    </div>
                    @error('slug') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group mb-0">
                    <label for="email" class="form-label">Admin email <span style="color: var(--color-danger);">*</span></label>
                    <input wire:model="email" type="email" id="email" class="input @error('email') input-error @enderror" required />
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="card mb-6">
                <h2 class="text-h4 font-heading mb-6" style="color: var(--color-text-primary);">Regional settings</h2>

                <div class="grid gap-4 mb-4" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group">
                        <label for="country" class="form-label">Country</label>
                        <select wire:model="country" id="country" class="input select @error('country') input-error @enderror">
                            @foreach ($this->countries as $code => $label)
                                <option value="{{ $code }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('country') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="currency" class="form-label">Currency</label>
                        <select wire:model="currency" id="currency" class="input select @error('currency') input-error @enderror">
                            @foreach ($this->currencies as $code => $label)
                                <option value="{{ $code }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('currency') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="timezone" class="form-label">Timezone</label>
                    <select wire:model="timezone" id="timezone" class="input select @error('timezone') input-error @enderror">
                        @foreach ($this->timezones as $tz => $label)
                            <option value="{{ $tz }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('timezone') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('platform.tenants.show', $tenant) }}" wire:navigate class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:loading.class="btn-loading">
                    <span wire:loading.remove>Save changes</span>
                    <span wire:loading>Saving...</span>
                </button>
            </div>

        </form>
    </div>
</div>