{{--
    resources/views/livewire/platform/tenants/create-tenant.blade.php

    Single column on mobile, two-column (form + info panel) on lg+.
    Uses Tailwind grid classes for clean responsive behaviour.
--}}

<div>
    {{-- Page header --}}
    <div class="page-header flex items-center gap-4">
        <a href="{{ route('platform.tenants.index') }}" wire:navigate class="btn-icon" aria-label="Back to churches">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <div>
            <h1 class="page-title">Add church</h1>
            <p class="page-subtitle">Register a new church organisation on HavenOS</p>
        </div>
    </div>

    {{-- Grid — single column mobile, two columns desktop --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Form — takes 3 of 5 columns on desktop --}}
        <div class="lg:col-span-3">
            <form wire:submit="create" novalidate>

                <div class="card mb-6">
                    <h2 class="text-h4 font-heading mb-6" style="color: var(--color-text-primary);">Church details</h2>

                    <div class="form-group mb-4">
                        <label for="name" class="form-label">
                            Church name <span style="color: var(--color-danger);">*</span>
                        </label>
                        <input
                            wire:model.live="name"
                            type="text"
                            id="name"
                            class="input @error('name') input-error @enderror"
                            placeholder="e.g. Grace Chapel International"
                            autocomplete="off"
                            autofocus
                            required
                            style="font-size: 13px;"
                        />
                        @error('name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="slug" class="form-label">
                            Church URL slug <span style="color: var(--color-danger);">*</span>
                        </label>
                        <div class="flex items-center" style="gap: 0;">
                            <span
                                class="input flex-shrink-0 flex items-center"
                                style="width: auto; border-right: none; border-radius: 5px 0 0 5px; background: var(--color-surface-raised); color: var(--color-text-muted); font-size: 13px; padding: 0 12px; white-space: nowrap; cursor: default;"
                                aria-hidden="true"
                            >
                                havenos.com/
                            </span>
                            <input
                                wire:model.live="slug"
                                type="text"
                                id="slug"
                                class="input @error('slug') input-error @enderror"
                                style="border-radius: 0 5px 5px 0; flex: 1; font-size: 13px;"
                                placeholder="grace-chapel"
                                autocomplete="off"
                                required
                            />
                        </div>
                        @error('slug')
                            <p class="form-error">{{ $message }}</p>
                        @else
                            <p class="form-hint">Auto-generated from the name. Lowercase letters, numbers, and hyphens only.</p>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label for="email" class="form-label">
                            Admin email <span style="color: var(--color-danger);">*</span>
                        </label>
                        <input
                            wire:model="email"
                            type="email"
                            id="email"
                            class="input @error('email') input-error @enderror"
                            placeholder="pastor@gracechapel.org"
                            autocomplete="off"
                            required
                            style="font-size: 13px;"
                        />
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="card mb-6">
                    <h2 class="text-h4 font-heading mb-6" style="color: var(--color-text-primary);">Regional settings</h2>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="form-group">
                            <label for="country" class="form-label">Country <span style="color: var(--color-danger);">*</span></label>
                            <select wire:model.live="country" id="country" class="input select @error('country') input-error @enderror">
                                @foreach ($this->countries as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('country') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="form-group">
                            <label for="currency" class="form-label">Currency <span style="color: var(--color-danger);">*</span></label>
                            <select wire:model="currency" id="currency" class="input select @error('currency') input-error @enderror">
                                @foreach ($this->currencies as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('currency') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="timezone" class="form-label">Timezone <span style="color: var(--color-danger);">*</span></label>
                        <select wire:model="timezone" id="timezone" class="input select @error('timezone') input-error @enderror">
                            @foreach ($this->timezones as $tz => $label)
                                <option value="{{ $tz }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('timezone') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('platform.tenants.index') }}" wire:navigate class="btn btn-secondary">Cancel</a>
                    <button
                        type="submit"
                        class="btn btn-primary"
                        wire:loading.attr="disabled"
                        wire:loading.class="btn-loading"
                    >
                        <span wire:loading.remove>Register church</span>
                        <span wire:loading>Registering...</span>
                    </button>
                </div>

            </form>
        </div>

        {{-- Info panel — takes 2 of 5 columns on desktop, hidden on mobile --}}
        <div class="hidden lg:block lg:col-span-2">
            <div class="card" style="position: sticky; top: 84px;">
                <h3 class="text-h4 font-heading mb-5" style="color: var(--color-text-primary);">What happens next</h3>

                @foreach ([
                    ['step' => '1', 'title' => 'Church is registered',    'desc' => 'A new isolated tenant account is created immediately.'],
                    ['step' => '2', 'title' => '30-day trial begins',      'desc' => 'Full feature access during the trial — no payment needed.'],
                    ['step' => '3', 'title' => 'Welcome email sent',       'desc' => 'The admin email receives login instructions and a setup guide.'],
                    ['step' => '4', 'title' => 'Church sets up branches',  'desc' => 'The HQ admin creates branches and invites users via the wizard.'],
                ] as $item)
                    <div class="flex items-start gap-3 mb-4 pb-4" style="border-bottom: 1px solid var(--color-border);">
                        {{-- Step number bubble --}}
                        <div
                            class="flex-shrink-0 flex items-center justify-center font-heading font-semibold"
                            style="width: 26px; height: 26px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: 50%; font-size: 12px;"
                            aria-hidden="true"
                        >
                            {{ $item['step'] }}
                        </div>
                        <div>
                            <p class="font-medium" style="color: var(--color-text-primary); font-size: 13px; line-height: 1.4;">{{ $item['title'] }}</p>
                            <p style="color: var(--color-text-muted); font-size: 12px; margin-top: 2px; line-height: 1.5;">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach

                {{-- Trial notice --}}
                <div class="alert alert-info" role="note" style="margin-top: 4px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0 mt-0.5">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span style="color: var(--color-text-primary); font-size: 12px;">
                        The church can choose a paid plan at any point during or after the 30-day trial.
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>