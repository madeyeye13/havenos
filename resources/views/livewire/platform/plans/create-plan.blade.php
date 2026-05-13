{{--
    resources/views/livewire/platform/plans/create-plan.blade.php

    Modal open/close is pure Alpine — instant, no server round-trip.
    Only addFeature uses wire:click because it needs to hit the server.
    All input placeholder text is 13px per project standard.
--}}

{{--
    x-data initialises showFeatureModal as false always.
    No @boolean() binding — Livewire does not own this state.
    close-feature-modal event dispatched by Livewire after addFeature succeeds.
--}}
<div
    x-data="{ showFeatureModal: false }"
    @close-feature-modal.window="showFeatureModal = false"
>

    {{-- Toast --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="message = $event.detail.message; type = $event.detail.type; show = true; setTimeout(() => show = false, 4000);"
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 right-6 z-50"
        style="min-width: 300px; pointer-events: none;"
        role="alert"
        aria-live="polite"
    >
        <div class="flex items-center gap-3 px-4 py-3" style="background: var(--color-surface); border: 1px solid var(--color-border); border-left: 3px solid var(--color-success); border-radius: var(--radius-lg);">
            <p style="font-size: 13px; color: var(--color-text-primary); font-weight: 500;" x-text="message"></p>
        </div>
    </div>

    {{-- Page header --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('platform.plans.index') }}" class="btn-icon" aria-label="Back to plans">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 22px; font-weight: 600; color: var(--color-text-primary); letter-spacing: -0.02em;">Create plan</h1>
            <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 3px;">Define a new subscription tier for churches</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- ── FORM — 3/5 cols desktop, full width mobile ──────────────── --}}
        <div class="lg:col-span-3">
            <form wire:submit="create" novalidate>

                {{-- Identity --}}
                <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 24px; margin-bottom: 16px;">
                    <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 20px;">Plan identity</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div class="form-group">
                            <label for="name" class="form-label">Name <span style="color: var(--color-danger);">*</span></label>
                            <input wire:model.live="name" type="text" id="name" class="input @error('name') input-error @enderror" placeholder="e.g. Growth" style="font-size: 13px;" autofocus required />
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group">
                            <label for="slug" class="form-label">Slug <span style="color: var(--color-danger);">*</span></label>
                            <input wire:model.live="slug" type="text" id="slug" class="input @error('slug') input-error @enderror" placeholder="growth" style="font-size: 13px;" required />
                            @error('slug') <p class="form-error">{{ $message }}</p>
                            @else <p class="form-hint">Auto-generated. Cannot be changed later.</p>
                            @enderror
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; background: var(--color-surface-raised); border-radius: var(--radius-md);">
                        <div>
                            <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">Publish plan</p>
                            <p style="font-size: 12px; color: var(--color-text-muted);">Inactive plans are hidden from church selection</p>
                        </div>
                        <label class="toggle" aria-label="Plan active status">
                            <input wire:model="isActive" type="checkbox" />
                            <span class="toggle-track"></span>
                            <span class="toggle-thumb"></span>
                        </label>
                    </div>
                </div>

                {{-- Pricing --}}
                <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 24px; margin-bottom: 16px;">
                    <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Pricing</h2>
                    <p style="font-size: 12px; color: var(--color-text-muted); margin-bottom: 20px;">Enter amounts in kobo — ₦1 = 100 kobo</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div class="form-group">
                            <label for="priceMonthly" class="form-label">Monthly (kobo)</label>
                            <input wire:model.live="priceMonthly" type="number" id="priceMonthly" min="0" class="input @error('priceMonthly') input-error @enderror" placeholder="0" style="font-size: 13px;" />
                            @error('priceMonthly') <p class="form-error">{{ $message }}</p> @enderror
                            @if ($priceMonthly > 0)
                                <p class="form-hint" style="color: var(--color-success);">₦{{ number_format($priceMonthly / 100) }}/month</p>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="priceYearly" class="form-label">Yearly (kobo)</label>
                            <input wire:model.live="priceYearly" type="number" id="priceYearly" min="0" class="input @error('priceYearly') input-error @enderror" placeholder="0" style="font-size: 13px;" />
                            @error('priceYearly') <p class="form-error">{{ $message }}</p> @enderror
                            @if ($priceYearly > 0)
                                <p class="form-hint" style="color: var(--color-success);">₦{{ number_format($priceYearly / 100) }}/year</p>
                            @endif
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="currency" class="form-label">Currency</label>
                        <select wire:model="currency" id="currency" class="input select" style="font-size: 13px;">
                            <option value="NGN">Nigerian Naira (NGN)</option>
                            <option value="USD">US Dollar (USD)</option>
                            <option value="GBP">British Pound (GBP)</option>
                        </select>
                    </div>
                </div>

                {{-- Limits --}}
                <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 24px; margin-bottom: 16px;">
                    <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Resource limits</h2>
                    <p style="font-size: 12px; color: var(--color-text-muted); margin-bottom: 20px;">Use -1 for unlimited</p>

                    <div class="grid grid-cols-3 gap-4">
                        @foreach ([
                            ['id' => 'limitBranches', 'model' => 'limitBranches', 'label' => 'Branches', 'value' => $limitBranches],
                            ['id' => 'limitMembers',  'model' => 'limitMembers',  'label' => 'Members',  'value' => $limitMembers],
                            ['id' => 'limitUsers',    'model' => 'limitUsers',    'label' => 'Users',    'value' => $limitUsers],
                        ] as $field)
                            <div style="background: var(--color-surface-raised); border-radius: var(--radius-md); padding: 14px;">
                                <label for="{{ $field['id'] }}" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--color-text-muted); display: block; margin-bottom: 8px;">{{ $field['label'] }}</label>
                                <input wire:model.live="{{ $field['model'] }}" type="number" id="{{ $field['id'] }}" min="-1" class="input" style="background: var(--color-surface); margin-bottom: 6px; font-size: 13px;" />
                                <p style="font-size: 11px; color: var(--color-primary); font-weight: 500;">
                                    {{ $field['value'] == -1 ? '∞ Unlimited' : number_format($field['value']) . ' max' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Mobile feature section — hidden on desktop --}}
                <div class="lg:hidden" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); margin-bottom: 16px; overflow: hidden;">
                    <div style="padding: 16px 20px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-primary);">Features</h2>
                            <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 1px;">{{ count($selectedFeatures) }} selected</p>
                        </div>
                        {{-- Alpine only — no wire:click, opens instantly --}}
                        <button
                            type="button"
                            @click="showFeatureModal = true"
                            style="display: inline-flex; align-items: center; justify-content: center; gap: 5px; font-size: 12px; font-weight: 500; color: var(--color-primary); background: var(--color-primary-subtle); border: none; border-radius: var(--radius-sm); padding: 6px 12px; cursor: pointer; line-height: 1;"
                        >
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            New feature
                        </button>
                    </div>

                    @forelse ($this->availableFeatures as $feature)
                        <label wire:key="mobile-{{ $feature->id }}" style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 20px; cursor: pointer; border-bottom: 1px solid var(--color-border); {{ in_array((string)$feature->id, $selectedFeatures) ? 'background: var(--color-primary-subtle);' : '' }}">
                            <input wire:model.live="selectedFeatures" type="checkbox" value="{{ $feature->id }}" class="checkbox" style="margin-top: 2px; flex-shrink: 0;" />
                            <div>
                                <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">{{ $feature->name }}</p>
                                <p style="font-size: 11px; color: var(--color-text-muted); font-family: monospace; margin-top: 1px;">{{ $feature->key }}</p>
                            </div>
                        </label>
                    @empty
                        <div style="padding: 24px 20px; text-align: center;">
                            <p style="font-size: 13px; color: var(--color-text-muted);">No features yet. Create one above.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Form actions --}}
                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
                    <a href="{{ route('platform.plans.index') }}" class="btn btn-secondary">Discard</a>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:loading.class="btn-loading">
                        <span wire:loading.remove>Create plan</span>
                        <span wire:loading>Creating...</span>
                    </button>
                </div>

            </form>
        </div>

        {{-- ── DESKTOP FEATURE PANEL — 2/5 cols, hidden on mobile ─────── --}}
        <div class="hidden lg:block lg:col-span-2">
            <div style="position: sticky; top: 84px; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); overflow: hidden;">

                <div style="padding: 16px 20px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-primary);">Features</h2>
                        <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 1px;">{{ count($selectedFeatures) }} selected</p>
                    </div>
                    {{-- Alpine only — no wire:click, opens instantly --}}
                    <button
                        type="button"
                        @click="showFeatureModal = true"
                        style="display: inline-flex; align-items: center; justify-content: center; gap: 5px; font-size: 12px; font-weight: 500; color: var(--color-primary); background: var(--color-primary-subtle); border: none; border-radius: var(--radius-sm); padding: 5px 10px; cursor: pointer; line-height: 1;"
                    >
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        New feature
                    </button>
                </div>

                <div style="max-height: 500px; overflow-y: auto;">
                    @forelse ($this->availableFeatures as $feature)
                        <label wire:key="desktop-{{ $feature->id }}" style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 20px; cursor: pointer; border-bottom: 1px solid var(--color-border); transition: background 0.1s; {{ in_array((string)$feature->id, $selectedFeatures) ? 'background: var(--color-primary-subtle);' : '' }}">
                            <input wire:model.live="selectedFeatures" type="checkbox" value="{{ $feature->id }}" class="checkbox" style="margin-top: 2px; flex-shrink: 0;" />
                            <div style="min-width: 0;">
                                <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary); line-height: 1.3;">{{ $feature->name }}</p>
                                <p style="font-size: 11px; color: var(--color-text-muted); font-family: monospace; margin-top: 1px;">{{ $feature->key }}</p>
                                @if ($feature->description)
                                    <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 2px;">{{ $feature->description }}</p>
                                @endif
                            </div>
                        </label>
                    @empty
                        <div style="padding: 40px 20px; text-align: center;">
                            <p style="font-size: 13px; color: var(--color-text-muted);">No features yet.</p>
                            <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">Click "New feature" to create one.</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>

    </div>

    {{-- ── NEW FEATURE MODAL ────────────────────────────────────────────── --}}
    {{--
        Controlled entirely by Alpine showFeatureModal.
        No Livewire state involved in open/close.
        Backdrop click closes. Only addFeature wire:click hits the server.
        Transitions are short (150ms) so it feels instant.
    --}}
    <div
        x-show="showFeatureModal"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 flex items-center justify-center"
        style="background: rgba(0,0,0,0.45); backdrop-filter: blur(2px); padding: 16px; z-index: 9999;"
        role="dialog"
        aria-modal="true"
        aria-labelledby="create-feature-modal-title"
        @click.self="showFeatureModal = false"
    >
        <div
            x-show="showFeatureModal"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: 24px; width: 100%; max-width: 440px; max-height: 90vh; overflow-y: auto;"
            @click.stop
        >
            {{-- Header --}}
            <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 24px;">
                <div>
                    <h2 id="create-feature-modal-title" style="font-size: 16px; font-weight: 600; color: var(--color-text-primary);">New feature</h2>
                    <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 3px;">Will be auto-selected after creation</p>
                </div>
                {{-- Alpine only close --}}
                <button
                    type="button"
                    @click="showFeatureModal = false"
                    class="btn-icon"
                    style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;"
                    aria-label="Close modal"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            {{-- Feature name --}}
            <div class="form-group mb-4">
                <label for="newFeatureName" class="form-label">
                    Feature name <span style="color: var(--color-danger);">*</span>
                </label>
                <input
                    wire:model.live="newFeatureName"
                    type="text"
                    id="newFeatureName"
                    class="input @error('newFeatureName') input-error @enderror"
                    placeholder="e.g. SMS Broadcast"
                    style="font-size: 13px;"
                />
                @error('newFeatureName') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            {{-- Key --}}
            <div class="form-group mb-4">
                <label for="newFeatureKey" class="form-label">
                    Key <span style="color: var(--color-danger);">*</span>
                </label>
                <input
                    wire:model="newFeatureKey"
                    type="text"
                    id="newFeatureKey"
                    class="input @error('newFeatureKey') input-error @enderror"
                    placeholder="sms_broadcast"
                    style="font-family: monospace; font-size: 13px;"
                />
                @error('newFeatureKey') <p class="form-error">{{ $message }}</p>
                @else
                    <p class="form-hint">Auto-generated. Used in code to gate access. Cannot be changed after creation.</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="form-group mb-6">
                <label for="newFeatureDesc" class="form-label">
                    Description <span style="color: var(--color-text-muted);">(optional)</span>
                </label>
                <input
                    wire:model="newFeatureDesc"
                    type="text"
                    id="newFeatureDesc"
                    class="input"
                    placeholder="What does this feature unlock?"
                    style="font-size: 13px;"
                />
            </div>

            {{-- Actions --}}
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                {{-- Alpine only cancel — instant --}}
                <button
                    type="button"
                    @click="showFeatureModal = false"
                    class="btn btn-secondary btn-sm"
                >
                    Cancel
                </button>
                {{-- wire:click here is intentional — this one needs the server --}}
                <button
                    type="button"
                    wire:click="addFeature"
                    wire:loading.attr="disabled"
                    wire:loading.class="btn-loading"
                    wire:target="addFeature"
                    class="btn btn-primary btn-sm"
                >
                    <span wire:loading.remove wire:target="addFeature">Create feature</span>
                    <span wire:loading wire:target="addFeature">Creating...</span>
                </button>
            </div>
        </div>
    </div>

</div>