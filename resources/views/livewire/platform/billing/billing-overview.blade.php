{{--
    resources/views/livewire/platform/billing/billing-overview.blade.php
--}}

<div>
    <div class="flex items-start justify-between mb-8">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 22px; font-weight: 600; color: var(--color-text-primary); letter-spacing: -0.02em;">Billing</h1>
            <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 3px;">Revenue and subscription overview</p>
        </div>
        <a href="{{ route('platform.billing.subscriptions') }}" wire:navigate class="btn btn-secondary btn-sm">
            All subscriptions
        </a>
    </div>

    {{-- MRR Hero + 3 stats --}}
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 12px; margin-bottom: 28px;">

        {{-- MRR — highlighted --}}
        <div style="
            background: var(--color-primary);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            grid-column: span 2;
        ">
            <p style="font-size: 12px; font-weight: 500; color: rgba(255,255,255,0.65); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.06em;">Est. monthly recurring revenue</p>
            <p style="font-family: var(--font-heading); font-size: 36px; font-weight: 700; color: #ffffff; letter-spacing: -0.03em; line-height: 1;">
                ₦{{ number_format($this->stats['mrr']) }}
            </p>
            <p style="font-size: 12px; color: rgba(255,255,255,0.5); margin-top: 6px;">Across all active monthly plans</p>
        </div>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px 24px;">
            <p style="font-size: 12px; color: var(--color-text-muted); margin-bottom: 8px;">Active</p>
            <p style="font-family: var(--font-heading); font-size: 32px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em; line-height: 1;">{{ number_format($this->stats['active']) }}</p>
            <p style="font-size: 12px; color: var(--color-success); margin-top: 6px;">subscriptions</p>
        </div>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px 24px;">
            <p style="font-size: 12px; color: var(--color-text-muted); margin-bottom: 8px;">On trial</p>
            <p style="font-family: var(--font-heading); font-size: 32px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em; line-height: 1;">{{ number_format($this->stats['trial_tenants']) }}</p>
            <p style="font-size: 12px; color: var(--color-warning); margin-top: 6px;">churches</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Plan breakdown — 2 cols --}}
        <div class="lg:col-span-2">
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--color-border);">
                    <h2 style="font-size: 14px; font-weight: 600; color: var(--color-text-primary);">Subscribers by plan</h2>
                </div>
                @forelse ($this->planBreakdown as $plan)
                    <div
                        wire:key="{{ $plan->id }}"
                        style="padding: 14px 20px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; justify-content: space-between; gap: 12px;"
                    >
                        <div style="min-width: 0;">
                            <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $plan->name }}</p>
                            <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 1px;">
                                {{ $plan->price_monthly === 0 ? 'Free' : '₦' . number_format($plan->price_monthly / 100) . '/mo' }}
                            </p>
                        </div>
                        <div style="text-align: right; flex-shrink: 0;">
                            <p style="font-size: 18px; font-weight: 700; font-family: var(--font-heading); color: var(--color-text-primary); letter-spacing: -0.01em;">{{ $plan->active_count }}</p>
                            <p style="font-size: 11px; color: var(--color-text-muted);">{{ Str::plural('sub', $plan->active_count) }}</p>
                        </div>
                    </div>
                @empty
                    <div style="padding: 40px 20px; text-align: center;">
                        <p style="font-size: 13px; color: var(--color-text-muted);">No subscription data yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent activity — 3 cols --}}
        <div class="lg:col-span-3">
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); overflow: hidden;">
                <div style="padding: 16px 20px 16px 24px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; justify-content: space-between;">
                    <h2 style="font-size: 14px; font-weight: 600; color: var(--color-text-primary);">Recent activity</h2>
                    <a href="{{ route('platform.billing.subscriptions') }}" wire:navigate style="font-size: 12px; color: var(--color-primary); font-weight: 500;">View all</a>
                </div>
                <div style="overflow-x: auto;">
                    <table class="table" style="min-width: 380px;">
                        <thead>
                            <tr>
                                <th>Church</th>
                                <th>Plan</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->recentSubscriptions as $sub)
                                <tr wire:key="{{ $sub->id }}">
                                    <td>
                                        <a href="{{ route('platform.tenants.show', $sub->tenant) }}" wire:navigate style="font-size: 13px; font-weight: 500; color: var(--color-primary);">
                                            {{ $sub->tenant->name }}
                                        </a>
                                    </td>
                                    <td>
                                        <span style="font-size: 11px; font-weight: 500; padding: 2px 7px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: 4px;">
                                            {{ $sub->plan->name }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $color = match($sub->status) {
                                                'active'    => 'var(--color-success)',
                                                'cancelled' => 'var(--color-danger)',
                                                default     => 'var(--color-warning)',
                                            };
                                        @endphp
                                        <span style="font-size: 11px; font-weight: 500; color: {{ $color }}; text-transform: capitalize;">
                                            {{ $sub->status }}
                                        </span>
                                    </td>
                                    <td style="font-size: 12px; color: var(--color-text-muted); white-space: nowrap;">
                                        {{ $sub->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 40px; color: var(--color-text-muted); font-size: 13px;">
                                        No activity yet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>