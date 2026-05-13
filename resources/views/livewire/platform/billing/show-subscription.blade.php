{{--
    resources/views/livewire/platform/billing/show-subscription.blade.php
--}}

<div>
    {{-- Toast --}}
    <div
        x-data="{ show: false, message: '' }"
        x-on:notify.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 4000);"
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 right-6 z-50"
        style="min-width: 300px;"
        role="alert"
        aria-live="polite"
    >
        <div class="flex items-center gap-3 px-4 py-3" style="background: var(--color-surface); border: 1px solid var(--color-border); border-left: 3px solid var(--color-success); border-radius: var(--radius-lg);">
            <p style="font-size: 13px; color: var(--color-text-primary); font-weight: 500;" x-text="message"></p>
        </div>
    </div>

    {{-- Header --}}
    <div class="flex items-start justify-between mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('platform.billing.subscriptions') }}" wire:navigate class="btn-icon" aria-label="Back">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <div>
                <h1 style="font-family: var(--font-heading); font-size: 22px; font-weight: 600; color: var(--color-text-primary); letter-spacing: -0.02em;">
                    {{ $subscription->tenant->name }}
                </h1>
                <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 3px;">Subscription details</p>
            </div>
        </div>

        @if ($subscription->status === 'active')
            <div class="flex items-center gap-2">
                <button wire:click="$set('showChangePlanModal', true)" class="btn btn-secondary btn-sm">Change plan</button>
                <button wire:click="$set('showCancelModal', true)" class="btn btn-danger btn-sm">Cancel subscription</button>
            </div>
        @endif
    </div>

    {{-- Status banner --}}
    @php
        $statusConfig = match($subscription->status) {
            'active'    => ['bg' => 'var(--color-success-subtle)',  'text' => 'var(--color-success)',  'label' => 'Active'],
            'cancelled' => ['bg' => 'var(--color-danger-subtle)',   'text' => 'var(--color-danger)',   'label' => 'Cancelled'],
            'past_due'  => ['bg' => 'var(--color-warning-subtle)',  'text' => 'var(--color-warning)',  'label' => 'Past due'],
            default     => ['bg' => 'var(--color-surface-raised)',  'text' => 'var(--color-text-muted)', 'label' => ucfirst($subscription->status)],
        };
    @endphp
    <div style="background: {{ $statusConfig['bg'] }}; border-radius: var(--radius-lg); padding: 16px 24px; display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
        <span style="font-size: 13px; font-weight: 600; color: {{ $statusConfig['text'] }};">
            {{ $statusConfig['label'] }}
        </span>
        <span style="font-size: 13px; color: var(--color-text-secondary);">
            {{ $subscription->plan->name }} · {{ ucfirst($subscription->billing_cycle) }} billing · Renews {{ $subscription->current_period_end->format('M d, Y') }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Subscription details --}}
        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 24px;">
            <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 20px;">Subscription</h2>
            @foreach ([
                ['label' => 'Plan',         'value' => $subscription->plan->name],
                ['label' => 'Billing cycle','value' => ucfirst($subscription->billing_cycle)],
                ['label' => 'Amount',       'value' => $subscription->billing_cycle === 'yearly'
                    ? '₦' . number_format($subscription->plan->price_yearly / 100) . '/year'
                    : '₦' . number_format($subscription->plan->price_monthly / 100) . '/month'],
                ['label' => 'Period start', 'value' => $subscription->current_period_start->format('M d, Y')],
                ['label' => 'Period end',   'value' => $subscription->current_period_end->format('M d, Y')],
                ['label' => 'Cancelled at', 'value' => $subscription->cancelled_at?->format('M d, Y') ?? '—'],
            ] as $row)
                <div class="flex items-center justify-between py-3" style="border-bottom: 1px solid var(--color-border);">
                    <span style="font-size: 13px; color: var(--color-text-muted);">{{ $row['label'] }}</span>
                    <span style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">{{ $row['value'] }}</span>
                </div>
            @endforeach
        </div>

        {{-- Church details --}}
        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 24px;">
            <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 20px;">Church</h2>
            @foreach ([
                ['label' => 'Name',    'value' => $subscription->tenant->name],
                ['label' => 'Email',   'value' => $subscription->tenant->email],
                ['label' => 'Country', 'value' => $subscription->tenant->country],
                ['label' => 'Status',  'value' => ucfirst($subscription->tenant->status)],
            ] as $row)
                <div class="flex items-center justify-between py-3" style="border-bottom: 1px solid var(--color-border);">
                    <span style="font-size: 13px; color: var(--color-text-muted);">{{ $row['label'] }}</span>
                    <span style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">{{ $row['value'] }}</span>
                </div>
            @endforeach
            <div style="margin-top: 20px;">
                <a href="{{ route('platform.tenants.show', $subscription->tenant) }}" wire:navigate class="btn btn-secondary btn-sm">
                    View church profile
                </a>
            </div>
        </div>
    </div>

    {{-- Change plan modal --}}
    @if ($showChangePlanModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(2px);" role="dialog" aria-modal="true" aria-labelledby="change-plan-title">
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: 28px; width: 100%; max-width: 460px; margin: 0 16px;">

                <div class="flex items-center justify-between mb-6">
                    <h2 id="change-plan-title" style="font-size: 16px; font-weight: 600; color: var(--color-text-primary);">Change plan</h2>
                    <button wire:click="$set('showChangePlanModal', false)" class="btn-icon" aria-label="Close">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <div style="background: var(--color-warning-subtle); border-radius: var(--radius-md); padding: 12px 14px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="color: var(--color-warning); flex-shrink: 0; margin-top: 1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <p style="font-size: 13px; color: var(--color-text-primary); line-height: 1.5;">The current subscription will be cancelled immediately and a new one created on the selected plan.</p>
                </div>

                <div class="form-group mb-4">
                    <label for="newPlanId" class="form-label">New plan <span style="color: var(--color-danger);">*</span></label>
                    <select wire:model="newPlanId" id="newPlanId" class="input select @error('newPlanId') input-error @enderror">
                        <option value="">Select a plan...</option>
                        @foreach ($this->availablePlans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} — ₦{{ number_format($plan->price_monthly / 100) }}/mo</option>
                        @endforeach
                    </select>
                    @error('newPlanId') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group mb-6">
                    <label for="newBillingCycle" class="form-label">Billing cycle</label>
                    <select wire:model="newBillingCycle" id="newBillingCycle" class="input select">
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <button wire:click="$set('showChangePlanModal', false)" class="btn btn-secondary btn-sm">Cancel</button>
                    <button wire:click="changePlan" wire:loading.attr="disabled" wire:loading.class="btn-loading" class="btn btn-primary btn-sm">
                        <span wire:loading.remove>Confirm change</span>
                        <span wire:loading>Changing...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Cancel modal --}}
    @if ($showCancelModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(2px);" role="dialog" aria-modal="true" aria-labelledby="cancel-sub-title">
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: 28px; width: 100%; max-width: 400px; margin: 0 16px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <div style="width: 36px; height: 36px; background: var(--color-danger-subtle); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="color: var(--color-danger);"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    </div>
                    <h2 id="cancel-sub-title" style="font-size: 16px; font-weight: 600; color: var(--color-text-primary);">Cancel subscription?</h2>
                </div>
                <p style="font-size: 13px; color: var(--color-text-muted); line-height: 1.6; margin-bottom: 24px;">
                    The church retains access until
                    <strong style="color: var(--color-text-primary);">{{ $subscription->current_period_end->format('M d, Y') }}</strong>.
                    After that date access is revoked automatically.
                </p>
                <div class="flex justify-end gap-3">
                    <button wire:click="$set('showCancelModal', false)" class="btn btn-secondary btn-sm">Keep active</button>
                    <button wire:click="cancel" wire:loading.attr="disabled" wire:loading.class="btn-loading" class="btn btn-danger btn-sm">
                        <span wire:loading.remove>Cancel subscription</span>
                        <span wire:loading>Cancelling...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>