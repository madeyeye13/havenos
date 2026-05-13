{{--
    resources/views/livewire/platform/plans/show-plan.blade.php
--}}

<div>
    {{-- Header --}}
    <div class="flex items-start justify-between mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('platform.plans.index') }}" wire:navigate class="btn-icon" aria-label="Back">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 style="font-family: var(--font-heading); font-size: 22px; font-weight: 600; color: var(--color-text-primary); letter-spacing: -0.02em;">{{ $plan->name }}</h1>
                    <span style="font-size: 11px; font-weight: 500; padding: 2px 8px; border-radius: 20px; {{ $plan->is_active ? 'background: var(--color-success-subtle); color: var(--color-success);' : 'background: var(--color-surface-raised); color: var(--color-text-muted);' }}">
                        {{ $plan->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <p style="font-size: 13px; color: var(--color-text-muted); font-family: monospace; margin-top: 3px;">{{ $plan->slug }}</p>
            </div>
        </div>
        <a href="{{ route('platform.plans.edit', $plan) }}" wire:navigate class="btn btn-secondary btn-sm">Edit plan</a>
    </div>

    {{-- Stats bar --}}
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 24px;">
        @foreach ([
            ['label' => 'Active subscribers', 'value' => number_format($this->stats['active'])],
            ['label' => 'Cancelled',          'value' => number_format($this->stats['cancelled'])],
            ['label' => 'Est. monthly revenue','value' => '₦' . number_format($this->stats['revenue'])],
        ] as $stat)
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px 24px;">
                <p style="font-size: 12px; color: var(--color-text-muted); margin-bottom: 6px;">{{ $stat['label'] }}</p>
                <p style="font-family: var(--font-heading); font-size: 26px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em;">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Plan config — 2 cols --}}
        <div class="lg:col-span-2 flex flex-col gap-4">

            {{-- Pricing card --}}
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px 24px;">
                <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 16px;">Pricing</h2>
                @foreach ([
                    ['label' => 'Monthly', 'value' => $plan->price_monthly === 0 ? 'Free' : '₦' . number_format($plan->price_monthly / 100)],
                    ['label' => 'Yearly',  'value' => $plan->price_yearly  === 0 ? 'Free' : '₦' . number_format($plan->price_yearly / 100)],
                    ['label' => 'Currency','value' => $plan->currency],
                ] as $row)
                    <div class="flex items-center justify-between py-3" style="border-bottom: 1px solid var(--color-border);">
                        <span style="font-size: 13px; color: var(--color-text-muted);">{{ $row['label'] }}</span>
                        <span style="font-size: 13px; font-weight: 600; color: var(--color-text-primary);">{{ $row['value'] }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Limits card --}}
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px 24px;">
                <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 16px;">Limits</h2>
                @foreach ($plan->limits ?? [] as $resource => $limit)
                    <div class="flex items-center justify-between py-3" style="border-bottom: 1px solid var(--color-border);">
                        <span style="font-size: 13px; color: var(--color-text-muted); text-transform: capitalize;">{{ $resource }}</span>
                        <span style="font-size: 14px; font-weight: 700; color: var(--color-text-primary);">
                            {{ $limit === -1 ? '∞' : number_format($limit) }}
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Features card --}}
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px 24px;">
                <h2 style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px;">Features</h2>
                @if ($plan->features->isEmpty())
                    <p style="font-size: 13px; color: var(--color-text-muted); font-style: italic;">No features attached</p>
                @else
                    <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                        @foreach ($plan->features as $feature)
                            <span style="font-size: 11px; font-weight: 500; padding: 3px 10px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: 4px;">
                                {{ $feature->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Active subscribers — 3 cols --}}
        <div class="lg:col-span-3">
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); overflow: hidden;">
                <div style="padding: 16px 24px; border-bottom: 1px solid var(--color-border);">
                    <h2 style="font-size: 14px; font-weight: 600; color: var(--color-text-primary);">Active subscribers</h2>
                </div>
                <div style="overflow-x: auto;">
                    <table class="table" style="min-width: 360px;">
                        <thead>
                            <tr>
                                <th>Church</th>
                                <th>Cycle</th>
                                <th>Renews</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->subscriptions as $subscription)
                                <tr wire:key="{{ $subscription->id }}">
                                    <td>
                                        <a href="{{ route('platform.tenants.show', $subscription->tenant) }}" wire:navigate style="font-weight: 500; font-size: 13px; color: var(--color-primary);">
                                            {{ $subscription->tenant->name }}
                                        </a>
                                    </td>
                                    <td style="font-size: 13px; color: var(--color-text-secondary);">{{ ucfirst($subscription->billing_cycle) }}</td>
                                    <td style="font-size: 13px; color: var(--color-text-muted); white-space: nowrap;">{{ $subscription->current_period_end->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: 48px; color: var(--color-text-muted); font-size: 13px;">
                                        No active subscribers on this plan yet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($this->subscriptions->hasPages())
                    <div style="padding: 12px 24px; border-top: 1px solid var(--color-border);">
                        {{ $this->subscriptions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>