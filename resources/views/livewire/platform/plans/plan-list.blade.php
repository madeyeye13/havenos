{{--
    resources/views/livewire/platform/plans/plan-list.blade.php

    Fix: card footer uses flex with align-items: center so all icons
    sit on the same baseline regardless of card height above them.
--}}

<div>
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
        style="min-width: 300px;"
        role="alert"
        aria-live="polite"
    >
        <div class="flex items-center gap-3 px-4 py-3" style="background: var(--color-surface); border: 1px solid var(--color-border); border-left: 3px solid var(--color-success); border-radius: var(--radius-lg);">
            <p style="font-size: 13px; color: var(--color-text-primary); font-weight: 500;" x-text="message"></p>
        </div>
    </div>

    {{-- Page header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 22px; font-weight: 600; color: var(--color-text-primary); letter-spacing: -0.02em;">Plans</h1>
            <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 3px;">Subscription plans available to churches on HavenOS</p>
        </div>
        <a href="{{ route('platform.plans.create') }}" wire:navigate class="btn btn-primary" style="gap: 6px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New plan
        </a>
    </div>

    @if ($this->plans->isEmpty())
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 80px 24px; background: var(--color-surface); border: 1px dashed var(--color-border-strong); border-radius: var(--radius-lg); text-align: center;">
            <div style="width: 48px; height: 48px; background: var(--color-primary-subtle); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" style="color: var(--color-primary);"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </div>
            <p style="font-size: 15px; font-weight: 600; color: var(--color-text-primary); margin-bottom: 6px;">No plans yet</p>
            <p style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 20px;">Create your first subscription plan to start onboarding churches.</p>
            <a href="{{ route('platform.plans.create') }}" wire:navigate class="btn btn-primary btn-sm">Create first plan</a>
        </div>

    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
            @foreach ($this->plans as $plan)
                <div
                    wire:key="{{ $plan->id }}"
                    style="
                        background: var(--color-surface);
                        border: 1px solid var(--color-border);
                        border-radius: var(--radius-lg);
                        padding: 24px;
                        display: flex;
                        flex-direction: column;
                        transition: border-color 0.15s;
                    "
                    onmouseenter="this.style.borderColor='var(--color-border-strong)'"
                    onmouseleave="this.style.borderColor='var(--color-border)'"
                >
                    {{-- Top row: name + status badge --}}
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 4px;">
                        <h2 style="font-family: var(--font-heading); font-size: 17px; font-weight: 600; color: var(--color-text-primary);">
                            {{ $plan->name }}
                        </h2>
                        <span style="font-size: 11px; font-weight: 500; padding: 2px 8px; border-radius: 20px; flex-shrink: 0; margin-left: 8px; {{ $plan->is_active ? 'background: var(--color-success-subtle); color: var(--color-success);' : 'background: var(--color-surface-raised); color: var(--color-text-muted);' }}">
                            {{ $plan->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    {{-- Price --}}
                    <div style="margin-bottom: 20px;">
                        @if ($plan->price_monthly === 0)
                            <span style="font-family: var(--font-heading); font-size: 30px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em;">Free</span>
                        @else
                            <div style="display: flex; align-items: baseline; gap: 4px;">
                                <span style="font-family: var(--font-heading); font-size: 30px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em;">₦{{ number_format($plan->price_monthly / 100) }}</span>
                                <span style="font-size: 13px; color: var(--color-text-muted);">/month</span>
                            </div>
                            @if ($plan->price_yearly > 0)
                                <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 1px;">₦{{ number_format($plan->price_yearly / 100) }}/year</p>
                            @endif
                        @endif
                    </div>

                    {{-- Limits --}}
                    <div style="background: var(--color-surface-raised); border-radius: var(--radius-md); padding: 12px 14px; margin-bottom: 16px;">
                        @foreach ($plan->limits ?? [] as $resource => $limit)
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 3px 0;">
                                <span style="font-size: 12px; color: var(--color-text-muted); text-transform: capitalize;">{{ $resource }}</span>
                                <span style="font-size: 12px; font-weight: 600; color: var(--color-text-primary);">{{ $limit === -1 ? '∞' : number_format($limit) }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Features — flex-grow pushes footer to bottom --}}
                    <div style="flex: 1; margin-bottom: 16px;">
                        @if ($plan->features->isEmpty())
                            <p style="font-size: 12px; color: var(--color-text-muted); font-style: italic;">No features attached</p>
                        @else
                            <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                @foreach ($plan->features as $feature)
                                    <span style="font-size: 11px; font-weight: 500; padding: 3px 8px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: 4px;">{{ $feature->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Subscriber count --}}
                    <p style="font-size: 12px; color: var(--color-text-muted); margin-bottom: 16px;">
                        <strong style="color: var(--color-text-secondary);">{{ number_format($plan->subscriptions_count) }}</strong>
                        active {{ Str::plural('subscriber', $plan->subscriptions_count) }}
                    </p>

                    {{--
                        Footer actions — all in one flex row, align-items: center ensures
                        the View button and all icon buttons sit on the same horizontal line.
                        The View button uses flex: 1 to fill available space.
                    --}}
                    <div style="
                        display: flex;
                        align-items: center;
                        gap: 4px;
                        border-top: 1px solid var(--color-border);
                        padding-top: 16px;
                        margin-top: auto;
                    ">
                        {{-- View details — fills remaining space --}}
                        <a
                            href="{{ route('platform.plans.show', $plan) }}"
                            wire:navigate
                            class="btn btn-secondary btn-sm"
                            style="flex: 1; justify-content: center;"
                        >
                            View details
                        </a>

                        {{-- Edit --}}
                        <a
                            href="{{ route('platform.plans.edit', $plan) }}"
                            wire:navigate
                            class="btn-icon"
                            title="Edit plan"
                            aria-label="Edit {{ $plan->name }}"
                            style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>

                        {{-- Activate / Deactivate --}}
                        <button
                            wire:click="toggleActive('{{ $plan->id }}')"
                            wire:loading.attr="disabled"
                            class="btn-icon"
                            title="{{ $plan->is_active ? 'Deactivate plan' : 'Activate plan' }}"
                            aria-label="{{ $plan->is_active ? 'Deactivate' : 'Activate' }} {{ $plan->name }}"
                            style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; color: {{ $plan->is_active ? 'var(--color-warning)' : 'var(--color-success)' }};"
                        >
                            @if ($plan->is_active)
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                            @else
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                            @endif
                        </button>

                        {{-- Delete --}}
                        <button
                            wire:click="confirmDelete('{{ $plan->id }}')"
                            class="btn-icon"
                            title="Delete plan"
                            aria-label="Delete {{ $plan->name }}"
                            style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; color: var(--color-danger);"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Delete confirmation modal --}}
    @if ($confirmingDeleteId)
        @php $deletingPlan = \App\Models\Platform\Plan::find($confirmingDeleteId); @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(2px);" role="dialog" aria-modal="true" aria-labelledby="del-plan-title">
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: 28px; width: 100%; max-width: 400px; margin: 0 16px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <div style="width: 36px; height: 36px; background: var(--color-danger-subtle); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="color: var(--color-danger);"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                    </div>
                    <h2 id="del-plan-title" style="font-size: 16px; font-weight: 600; color: var(--color-text-primary);">Delete {{ $deletingPlan?->name }}</h2>
                </div>
                <p style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 24px; line-height: 1.6;">
                    This cannot be undone. Plans with active subscriptions are protected — deactivate them instead to hide from new signups.
                </p>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button wire:click="cancelDelete" class="btn btn-secondary btn-sm">Cancel</button>
                    <button wire:click="delete" wire:loading.attr="disabled" wire:loading.class="btn-loading" class="btn btn-danger btn-sm">
                        <span wire:loading.remove>Delete plan</span>
                        <span wire:loading>Deleting...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>