{{--
    resources/views/livewire/platform/billing/subscription-list.blade.php
--}}

<div>
    <div class="flex items-start justify-between mb-8">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 22px; font-weight: 600; color: var(--color-text-primary); letter-spacing: -0.02em;">Subscriptions</h1>
            <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 3px;">All church subscriptions on HavenOS</p>
        </div>
        <a href="{{ route('platform.billing.index') }}" wire:navigate class="btn btn-secondary btn-sm">
            Billing overview
        </a>
    </div>

    {{-- Filter bar --}}
    <div class="flex items-center gap-2 mb-6 flex-wrap">
        @foreach (['' => 'All', 'active' => 'Active', 'cancelled' => 'Cancelled', 'past_due' => 'Past due'] as $val => $label)
            <button
                wire:click="$set('status', '{{ $val }}')"
                style="
                    font-size: 12px;
                    font-weight: 500;
                    padding: 5px 12px;
                    border-radius: 20px;
                    border: 1px solid;
                    cursor: pointer;
                    transition: all 0.15s;
                    {{ $status === $val
                        ? 'background: var(--color-primary); color: #fff; border-color: var(--color-primary);'
                        : 'background: transparent; color: var(--color-text-secondary); border-color: var(--color-border);'
                    }}
                "
            >{{ $label }}</button>
        @endforeach

        <div class="relative" style="margin-left: auto; width: 220px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--color-text-muted);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input
                wire:model.live.debounce.400ms="search"
                type="search"
                placeholder="Search churches..."
                class="input"
                style="padding-left: 34px; height: 36px; font-size: 13px;"
                aria-label="Search subscriptions"
            />
        </div>
    </div>

    {{-- Table --}}
    <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="min-width: 580px;">
                <thead>
                    <tr>
                        <th>Church</th>
                        <th>Plan</th>
                        <th>Cycle</th>
                        <th>Status</th>
                        <th>Period end</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->subscriptions as $sub)
                        <tr wire:key="{{ $sub->id }}">
                            <td>
                                <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">{{ $sub->tenant->name }}</p>
                                <p style="font-size: 11px; color: var(--color-text-muted);">{{ $sub->tenant->email }}</p>
                            </td>
                            <td>
                                <span style="font-size: 11px; font-weight: 500; padding: 2px 7px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: 4px;">
                                    {{ $sub->plan->name }}
                                </span>
                            </td>
                            <td style="font-size: 13px; color: var(--color-text-secondary);">{{ ucfirst($sub->billing_cycle) }}</td>
                            <td>
                                @php
                                    [$bg, $color] = match($sub->status) {
                                        'active'    => ['var(--color-success-subtle)', 'var(--color-success)'],
                                        'cancelled' => ['var(--color-danger-subtle)',  'var(--color-danger)'],
                                        'past_due'  => ['var(--color-warning-subtle)', 'var(--color-warning)'],
                                        default     => ['var(--color-surface-raised)', 'var(--color-text-muted)'],
                                    };
                                @endphp
                                <span style="font-size: 11px; font-weight: 500; padding: 2px 8px; border-radius: 20px; background: {{ $bg }}; color: {{ $color }};">
                                    {{ ucfirst($sub->status) }}
                                </span>
                            </td>
                            <td style="font-size: 13px; color: var(--color-text-muted); white-space: nowrap;">
                                {{ $sub->current_period_end->format('M d, Y') }}
                                @if ($sub->current_period_end->isPast() && $sub->status === 'active')
                                    <span style="font-size: 10px; font-weight: 600; color: var(--color-danger); margin-left: 4px;">EXPIRED</span>
                                @endif
                            </td>
                            <td>
                                <a
                                    href="{{ route('platform.billing.subscriptions.show', $sub) }}"
                                    wire:navigate
                                    class="btn-icon"
                                    title="View"
                                    aria-label="View subscription for {{ $sub->tenant->name }}"
                                >
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 60px; color: var(--color-text-muted); font-size: 13px;">
                                @if ($search || $status)
                                    No subscriptions match your filters
                                @else
                                    No subscriptions yet
                                @endif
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