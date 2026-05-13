{{--
    resources/views/livewire/platform/dashboard.blade.php

    Stats grid collapses gracefully:
    — mobile:  2 columns
    — tablet:  2 columns
    — desktop: 4 columns
--}}

<div>
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">HavenOS platform overview</p>
    </div>

    {{-- Stats — 2 cols on mobile, 4 cols on desktop --}}
    <div class="mb-8" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
        @foreach ($this->stats as $stat)
            <div class="card-stat">
                <p class="text-small" style="color: var(--color-text-muted);">{{ $stat['label'] }}</p>
                <p class="font-heading font-semibold" style="font-size: 28px; color: var(--color-text-primary); line-height: 1.2; margin-top: 4px;">
                    {{ number_format($stat['value']) }}
                </p>
            </div>
        @endforeach
    </div>

    {{-- Override to 4 cols on large screens --}}
    <style>
        @media (min-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(4, 1fr) !important; }
        }
    </style>

    {{-- Recent churches --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div class="flex items-center justify-between px-6 py-4" style="border-bottom: 1px solid var(--color-border);">
            <h2 class="text-h4 font-heading" style="color: var(--color-text-primary);">Recent churches</h2>
            <a href="{{ route('platform.tenants.index') }}" wire:navigate class="text-small" style="color: var(--color-primary);">View all</a>
        </div>

        {{-- Scrollable on mobile so table never overflows --}}
        <div style="overflow-x: auto;">
            <table class="table" style="min-width: 560px;">
                <thead>
                    <tr>
                        <th>Church</th>
                        <th>Country</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->recentTenants as $tenant)
                        <tr wire:key="{{ $tenant->id }}">
                            <td>
                                <div>
                                    <p class="font-medium" style="color: var(--color-text-primary);">{{ $tenant->name }}</p>
                                    <p style="color: var(--color-text-muted); font-size: 12px;">{{ $tenant->slug }}.havenos.com</p>
                                </div>
                            </td>
                            <td style="color: var(--color-text-secondary);">{{ $tenant->country }}</td>
                            <td style="color: var(--color-text-secondary);">{{ $tenant->activeSubscription?->plan?->name ?? '—' }}</td>
                            <td>
                                <span class="badge @switch($tenant->status)
                                    @case('active') badge-success @break
                                    @case('trial') badge-warning @break
                                    @case('suspended') badge-danger @break
                                    @default badge-neutral
                                @endswitch">
                                    {{ ucfirst($tenant->status) }}
                                </span>
                            </td>
                            <td style="color: var(--color-text-muted); font-size: 13px; white-space: nowrap;">
                                {{ $tenant->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8" style="color: var(--color-text-muted);">
                                No churches registered yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>