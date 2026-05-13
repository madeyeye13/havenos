{{--
    resources/views/livewire/platform/tenants/show-tenant.blade.php
--}}

<div>
    {{-- Toast --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="message = $event.detail.message; type = $event.detail.type; show = true; setTimeout(() => show = false, 4000);"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 right-6 z-50"
        style="min-width: 280px;"
        role="alert"
        aria-live="polite"
    >
        <div class="card card-sm flex items-center gap-3" style="border-left: 3px solid var(--color-success);">
            <p class="text-small" style="color: var(--color-text-primary);" x-text="message"></p>
        </div>
    </div>

    {{-- Page header --}}
    <div class="page-header flex items-start justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('platform.tenants.index') }}" wire:navigate class="btn-icon" aria-label="Back to churches">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="page-title">{{ $tenant->name }}</h1>
                    @php
                        $badgeClass = match($tenant->status) {
                            'active'    => 'badge-success',
                            'trial'     => 'badge-warning',
                            'suspended' => 'badge-danger',
                            default     => 'badge-neutral',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($tenant->status) }}</span>
                </div>
                <p class="page-subtitle">{{ $tenant->slug }}.havenos.com</p>
            </div>
        </div>

        {{-- Header actions --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('platform.tenants.edit', $tenant) }}" wire:navigate class="btn btn-secondary">
                Edit details
            </a>

            @if ($tenant->status === 'suspended')
                <button wire:click="activate" class="btn btn-primary">
                    Activate
                </button>
            @else
                <button wire:click="$set('showSuspendModal', true)" class="btn btn-danger">
                    Suspend
                </button>
            @endif
        </div>
    </div>

    {{-- Stats row --}}
    <div class="grid gap-4 mb-6" style="grid-template-columns: repeat(4, 1fr);">
        @foreach ([
            ['label' => 'Branches',    'value' => $this->stats['branches']],
            ['label' => 'Members',     'value' => $this->stats['members']],
            ['label' => 'Users',       'value' => $this->stats['users']],
            ['label' => 'Departments', 'value' => $this->stats['departments']],
        ] as $stat)
            <div class="card-stat">
                <p class="text-small" style="color: var(--color-text-muted);">{{ $stat['label'] }}</p>
                <p class="font-heading font-semibold" style="font-size: 28px; color: var(--color-text-primary); line-height: 1.2;">
                    {{ number_format($stat['value']) }}
                </p>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6" style="grid-template-columns: 1fr 1fr;">

        {{-- Left — church details --}}
        <div class="card">
            <h2 class="text-h4 font-heading mb-6" style="color: var(--color-text-primary);">
                Church details
            </h2>

            <dl class="space-y-4">
                @foreach ([
                    ['label' => 'Email',    'value' => $tenant->email],
                    ['label' => 'Country',  'value' => $tenant->country],
                    ['label' => 'Currency', 'value' => $tenant->currency],
                    ['label' => 'Timezone', 'value' => $tenant->timezone],
                    ['label' => 'Registered', 'value' => $tenant->created_at->format('M d, Y')],
                    ['label' => 'Trial ends', 'value' => $tenant->trial_ends_at?->format('M d, Y') ?? '—'],
                ] as $field)
                    <div class="flex items-start justify-between gap-4" style="padding-bottom: 16px; border-bottom: 1px solid var(--color-border);">
                        <dt class="text-small" style="color: var(--color-text-muted); flex-shrink: 0;">
                            {{ $field['label'] }}
                        </dt>
                        <dd class="text-small font-medium text-right" style="color: var(--color-text-primary);">
                            {{ $field['value'] }}
                        </dd>
                    </div>
                @endforeach
            </dl>

            {{-- Subscription --}}
            <div class="mt-4">
                <p class="text-small mb-2" style="color: var(--color-text-muted);">Subscription</p>
                @if ($tenant->activeSubscription)
                    <div class="flex items-center justify-between">
                        <span class="badge badge-primary text-small">
                            {{ $tenant->activeSubscription->plan->name }}
                        </span>
                        <span style="color: var(--color-text-muted); font-size: 12px;">
                            Renews {{ $tenant->activeSubscription->current_period_end->format('M d, Y') }}
                        </span>
                    </div>
                @else
                    <p style="color: var(--color-text-muted); font-size: 13px;">No active subscription</p>
                @endif
            </div>
        </div>

        {{-- Right — branches --}}
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="px-6 py-4 flex items-center justify-between" style="border-bottom: 1px solid var(--color-border);">
                <h2 class="text-h4 font-heading" style="color: var(--color-text-primary);">Branches</h2>
                <span class="badge badge-neutral">{{ $this->branches->count() }}</span>
            </div>

            @forelse ($this->branches as $branch)
                <div
                    class="px-6 py-4 flex items-center justify-between"
                    style="border-bottom: 1px solid var(--color-border);"
                    wire:key="{{ $branch->id }}"
                >
                    <div>
                        <p class="text-small font-medium" style="color: var(--color-text-primary);">
                            {{ $branch->name }}
                        </p>
                        <p style="color: var(--color-text-muted); font-size: 12px;">
                            {{ $branch->city }}, {{ $branch->country }}
                        </p>
                    </div>
                    <span class="badge @if($branch->type === 'hq') badge-primary @else badge-neutral @endif">
                        {{ ucfirst($branch->type) }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-8 text-center">
                    <p style="color: var(--color-text-muted); font-size: 13px;">No branches yet</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Danger zone --}}
    <div class="card mt-6" style="border-color: var(--color-danger-subtle);">
        <h2 class="text-h4 font-heading mb-1" style="color: var(--color-danger);">Danger zone</h2>
        <p class="text-small mb-4" style="color: var(--color-text-muted);">
            Deleting a church is permanent after 30 days. All data is soft-deleted first.
        </p>
        <button wire:click="$set('showDeleteModal', true)" class="btn btn-danger btn-sm">
            Delete church
        </button>
    </div>

    {{-- Suspend modal --}}
    @if ($showSuspendModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center" style="background: rgba(0,0,0,0.5);" role="dialog" aria-modal="true" aria-labelledby="suspend-title">
            <div class="card" style="width: 100%; max-width: 440px; margin: 0 16px;">
                <div class="flex items-start justify-between mb-4">
                    <h2 id="suspend-title" class="text-h4 font-heading" style="color: var(--color-text-primary);">Suspend {{ $tenant->name }}</h2>
                    <button wire:click="$set('showSuspendModal', false)" class="btn-icon" aria-label="Close">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="alert alert-danger mb-4" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span style="color: var(--color-text-primary);">All users of this church lose access immediately.</span>
                </div>
                <div class="form-group mb-6">
                    <label for="reason" class="form-label">Reason <span style="color: var(--color-text-muted);">(optional)</span></label>
                    <textarea wire:model="suspensionReason" id="reason" class="input textarea" rows="3" placeholder="Reason for suspension..."></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button wire:click="$set('showSuspendModal', false)" class="btn btn-secondary">Cancel</button>
                    <button wire:click="suspend" wire:loading.attr="disabled" wire:loading.class="btn-loading" class="btn btn-danger">
                        <span wire:loading.remove>Suspend</span>
                        <span wire:loading>Suspending...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Delete confirmation modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center" style="background: rgba(0,0,0,0.5);" role="dialog" aria-modal="true" aria-labelledby="delete-title">
            <div class="card" style="width: 100%; max-width: 400px; margin: 0 16px;">
                <h2 id="delete-title" class="text-h4 font-heading mb-2" style="color: var(--color-text-primary);">Delete {{ $tenant->name }}?</h2>
                <p class="text-small mb-6" style="color: var(--color-text-muted);">
                    This church will be soft-deleted immediately. Hard deletion occurs after 30 days.
                    This action cannot be undone after that point.
                </p>
                <div class="flex justify-end gap-3">
                    <button wire:click="$set('showDeleteModal', false)" class="btn btn-secondary">Cancel</button>
                    <button wire:click="delete" wire:loading.attr="disabled" wire:loading.class="btn-loading" class="btn btn-danger">
                        <span wire:loading.remove>Delete church</span>
                        <span wire:loading>Deleting...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>