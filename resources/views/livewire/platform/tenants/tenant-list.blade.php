{{--
    resources/views/livewire/platform/tenants/tenant-list.blade.php
--}}

<div>
    {{-- Toast notification listener --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="
            message = $event.detail.message;
            type    = $event.detail.type;
            show    = true;
            setTimeout(() => show = false, 4000);
        "
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 right-6 z-50"
        style="min-width: 280px;"
        role="alert"
        aria-live="polite"
    >
        <div
            class="card card-sm flex items-center gap-3"
            :style="type === 'success'
                ? 'border-left: 3px solid var(--color-success);'
                : 'border-left: 3px solid var(--color-danger);'"
        >
            {{-- Success icon --}}
            <template x-if="type === 'success'">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-success); flex-shrink: 0;" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </template>
            <p class="text-small flex-1" style="color: var(--color-text-primary);" x-text="message"></p>
        </div>
    </div>

    {{-- Page header --}}
    <div class="page-header flex items-start justify-between">
        <div>
            <h1 class="page-title">Churches</h1>
            <p class="page-subtitle">Manage all registered churches on HavenOS</p>
        </div>
        <a href="{{ route('platform.tenants.create') }}" wire:navigate class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Add church
        </a>
    </div>

    {{-- Stat pills --}}
    <div class="flex items-center gap-3 mb-6 flex-wrap">
        <button
            wire:click="$set('status', '')"
            class="btn btn-sm @if($status === '') btn-primary @else btn-secondary @endif"
        >
            All <span class="ml-1 opacity-70">{{ $this->stats['total'] }}</span>
        </button>
        <button
            wire:click="$set('status', 'active')"
            class="btn btn-sm @if($status === 'active') btn-primary @else btn-secondary @endif"
        >
            Active <span class="ml-1 opacity-70">{{ $this->stats['active'] }}</span>
        </button>
        <button
            wire:click="$set('status', 'trial')"
            class="btn btn-sm @if($status === 'trial') btn-primary @else btn-secondary @endif"
        >
            Trial <span class="ml-1 opacity-70">{{ $this->stats['trial'] }}</span>
        </button>
        <button
            wire:click="$set('status', 'suspended')"
            class="btn btn-sm @if($status === 'suspended') btn-primary @else btn-secondary @endif"
        >
            Suspended <span class="ml-1 opacity-70">{{ $this->stats['suspended'] }}</span>
        </button>
    </div>

    {{-- Search and filters --}}
    <div class="flex items-center gap-3 mb-6 flex-wrap">
        {{-- Search --}}
        <div class="relative flex-1" style="min-width: 240px; max-width: 400px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-text-muted);">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input
                wire:model.live.debounce.400ms="search"
                type="search"
                placeholder="Search churches..."
                class="input"
                style="padding-left: 38px;"
                aria-label="Search churches"
            />
        </div>

        {{-- Country filter --}}
        <select wire:model.live="country" class="input select" style="width: auto; min-width: 140px;" aria-label="Filter by country">
            <option value="">All countries</option>
            <option value="NG">Nigeria</option>
            <option value="GB">United Kingdom</option>
            <option value="US">United States</option>
            <option value="CA">Canada</option>
            <option value="GH">Ghana</option>
            <option value="ZA">South Africa</option>
            <option value="KE">Kenya</option>
        </select>

        {{-- Clear filters --}}
        @if ($search || $status || $country)
            <button wire:click="clearFilters" class="btn btn-ghost btn-sm" style="color: var(--color-text-muted);">
                Clear filters
            </button>
        @endif
    </div>

    {{-- Table --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div class="table-wrapper" style="border: none; border-radius: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Church</th>
                        <th>Country</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Loading skeleton --}}
                    <tr wire:loading.class.remove="hidden" class="hidden">
                        <td colspan="6" class="text-center py-6" style="color: var(--color-text-muted);">
                            Loading...
                        </td>
                    </tr>

                    @forelse ($this->tenants as $tenant)
                        <tr wire:key="{{ $tenant->id }}">
                            {{-- Church name + slug --}}
                            <td>
                                <div class="flex items-center gap-3">
                                    {{-- Avatar / initials --}}
                                    <div class="avatar avatar-sm flex-shrink-0">
                                        {{ strtoupper(substr($tenant->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a
                                            href="{{ route('platform.tenants.show', $tenant) }}"
                                            wire:navigate
                                            class="font-medium text-small"
                                            style="color: var(--color-text-primary);"
                                        >
                                            {{ $tenant->name }}
                                        </a>
                                        <p style="color: var(--color-text-muted); font-size: 12px;">
                                            {{ $tenant->slug }}.havenos.com
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Country --}}
                            <td style="color: var(--color-text-secondary);">
                                {{ $tenant->country }}
                            </td>

                            {{-- Plan --}}
                            <td>
                                @if ($tenant->activeSubscription?->plan)
                                    <span class="badge badge-primary">
                                        {{ $tenant->activeSubscription->plan->name }}
                                    </span>
                                @else
                                    <span style="color: var(--color-text-muted); font-size: 13px;">No plan</span>
                                @endif
                            </td>

                            {{-- Status badge --}}
                            <td>
                                @php
                                    $badgeClass = match($tenant->status) {
                                        'active'    => 'badge-success',
                                        'trial'     => 'badge-warning',
                                        'suspended' => 'badge-danger',
                                        'cancelled' => 'badge-neutral',
                                        default     => 'badge-neutral',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($tenant->status) }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td style="color: var(--color-text-muted); font-size: 13px;">
                                {{ $tenant->created_at->format('M d, Y') }}
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    {{-- View --}}
                                    <a href="{{ route('platform.tenants.show', $tenant) }}" wire:navigate class="btn-icon" title="View church" aria-label="View {{ $tenant->name }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('platform.tenants.edit', $tenant) }}" wire:navigate class="btn-icon" title="Edit church" aria-label="Edit {{ $tenant->name }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </a>

                                    {{-- Suspend / Activate toggle --}}
                                    @if ($tenant->status === 'suspended')
                                        <button
                                            wire:click="activate('{{ $tenant->id }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="activate('{{ $tenant->id }}')"
                                            class="btn-icon"
                                            title="Activate church"
                                            aria-label="Activate {{ $tenant->name }}"
                                            style="color: var(--color-success);"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                                <polyline points="22 4 12 14.01 9 11.01"/>
                                            </svg>
                                        </button>
                                    @else
                                        <button
                                            wire:click="confirmSuspend('{{ $tenant->id }}')"
                                            class="btn-icon"
                                            title="Suspend church"
                                            aria-label="Suspend {{ $tenant->name }}"
                                            style="color: var(--color-danger);"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10"/>
                                                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="text-center py-12">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-border-strong); margin: 0 auto 12px;" aria-hidden="true">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                        <polyline points="9 22 9 12 15 12 15 22"/>
                                    </svg>
                                    <p class="text-small font-medium mb-1" style="color: var(--color-text-secondary);">No churches found</p>
                                    <p style="color: var(--color-text-muted); font-size: 13px;">
                                        @if ($search || $status || $country)
                                            Try adjusting your search or filters
                                        @else
                                            Add the first church to get started
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($this->tenants->hasPages())
            <div class="px-6 py-4" style="border-top: 1px solid var(--color-border);">
                {{ $this->tenants->links() }}
            </div>
        @endif
    </div>

    {{-- Suspend confirmation modal --}}
    @if ($confirmingSuspendId)
        @php $suspendingTenant = \App\Models\Platform\Tenant::find($confirmingSuspendId); @endphp

        <div
            class="fixed inset-0 z-50 flex items-center justify-center"
            style="background: rgba(0,0,0,0.5);"
            role="dialog"
            aria-modal="true"
            aria-labelledby="suspend-modal-title"
        >
            <div class="card" style="width: 100%; max-width: 440px; margin: 0 16px;">
                {{-- Modal header --}}
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 id="suspend-modal-title" class="text-h4 font-heading" style="color: var(--color-text-primary);">
                            Suspend church
                        </h2>
                        <p class="text-small mt-1" style="color: var(--color-text-muted);">
                            {{ $suspendingTenant?->name }}
                        </p>
                    </div>
                    <button wire:click="cancelSuspend" class="btn-icon" aria-label="Close modal">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>

                {{-- Warning --}}
                <div class="alert alert-danger mb-4" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0 mt-0.5">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span style="color: var(--color-text-primary);">
                        All users of this church will lose access immediately.
                    </span>
                </div>

                {{-- Reason --}}
                <div class="form-group mb-6">
                    <label for="suspensionReason" class="form-label">
                        Reason <span style="color: var(--color-text-muted);">(optional)</span>
                    </label>
                    <textarea
                        wire:model="suspensionReason"
                        id="suspensionReason"
                        class="input textarea"
                        placeholder="Provide a reason for suspension..."
                        rows="3"
                    ></textarea>
                    <p class="form-hint">This is stored internally for reference.</p>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3">
                    <button wire:click="cancelSuspend" class="btn btn-secondary">
                        Cancel
                    </button>
                    <button
                        wire:click="suspend"
                        wire:loading.attr="disabled"
                        wire:loading.class="btn-loading"
                        class="btn btn-danger"
                    >
                        <span wire:loading.remove>Suspend church</span>
                        <span wire:loading>Suspending...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>