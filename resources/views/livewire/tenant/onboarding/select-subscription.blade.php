{{--
    resources/views/livewire/tenant/onboarding/select-subscription.blade.php

    Step 0 of onboarding — choose a plan or continue on trial.
    Plans displayed as comparison cards. Selected plan highlighted.
    Billing cycle toggle above cards.
--}}

<div style="max-width: 960px; margin: 0 auto; padding: 48px 24px;">

    {{-- Header --}}
    <div style="text-align: center; margin-bottom: 48px;">
        <p style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-primary); margin-bottom: 12px;">Step 1 of 4</p>
        <h1 style="font-family: var(--font-heading); font-size: 32px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em; margin-bottom: 12px;">
            Choose your plan
        </h1>
        <p style="font-size: 15px; color: var(--color-text-muted); max-width: 480px; margin: 0 auto; line-height: 1.6;">
            You can start with a 30-day free trial on any plan, or subscribe now.
            Upgrade or change plans at any time.
        </p>
    </div>

    {{-- Billing cycle toggle --}}
    <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 36px;">
        <span style="font-size: 13px; font-weight: 500; color: {{ $billingCycle === 'monthly' ? 'var(--color-text-primary)' : 'var(--color-text-muted)' }};">Monthly</span>

        <button
            type="button"
            wire:click="$set('billingCycle', '{{ $billingCycle === 'monthly' ? 'yearly' : 'monthly' }}')"
            style="
                position: relative;
                width: 44px;
                height: 24px;
                background: {{ $billingCycle === 'yearly' ? 'var(--color-primary)' : 'var(--color-border-strong)' }};
                border: none;
                border-radius: 12px;
                cursor: pointer;
                transition: background 0.2s;
            "
            aria-label="Toggle billing cycle"
        >
            <span style="
                position: absolute;
                top: 3px;
                left: {{ $billingCycle === 'yearly' ? '23px' : '3px' }};
                width: 18px;
                height: 18px;
                background: #fff;
                border-radius: 50%;
                transition: left 0.2s;
            "></span>
        </button>

        <span style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 500; color: {{ $billingCycle === 'yearly' ? 'var(--color-text-primary)' : 'var(--color-text-muted)' }};">
            Yearly
            <span style="font-size: 11px; font-weight: 600; padding: 2px 7px; background: var(--color-success-subtle); color: var(--color-success); border-radius: 20px;">Save ~17%</span>
        </span>
    </div>

    {{-- Plan cards --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 32px;">
        @foreach ($this->plans as $plan)
            @php
                $isSelected = $selectedPlanId === $plan->id;
                $price = $billingCycle === 'yearly' ? $plan->price_yearly : $plan->price_monthly;
                $period = $billingCycle === 'yearly' ? 'year' : 'month';
            @endphp

            <button
                type="button"
                wire:click="selectPlan('{{ $plan->id }}')"
                style="
                    text-align: left;
                    background: var(--color-surface);
                    border: 2px solid {{ $isSelected ? 'var(--color-primary)' : 'var(--color-border)' }};
                    border-radius: var(--radius-lg);
                    padding: 24px;
                    cursor: pointer;
                    transition: border-color 0.15s, box-shadow 0.15s;
                    position: relative;
                    {{ $isSelected ? 'box-shadow: 0 0 0 3px var(--color-primary-subtle);' : '' }}
                "
            >
                {{-- Selected indicator --}}
                @if ($isSelected)
                    <div style="position: absolute; top: 16px; right: 16px; width: 20px; height: 20px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                @endif

                <h2 style="font-family: var(--font-heading); font-size: 17px; font-weight: 600; color: var(--color-text-primary); margin-bottom: 8px;">
                    {{ $plan->name }}
                </h2>

                <div style="margin-bottom: 20px;">
                    @if ($price === 0)
                        <span style="font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em;">Free</span>
                    @else
                        <div style="display: flex; align-items: baseline; gap: 3px;">
                            <span style="font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: var(--color-primary); letter-spacing: -0.02em;">
                                ₦{{ number_format($price / 100) }}
                            </span>
                            <span style="font-size: 13px; color: var(--color-text-muted);">/{{ $period }}</span>
                        </div>
                    @endif
                </div>

                {{-- Limits --}}
                <div style="margin-bottom: 16px; display: flex; flex-direction: column; gap: 6px;">
                    @foreach ($plan->limits ?? [] as $resource => $limit)
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--color-text-secondary);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true" style="color: var(--color-success); flex-shrink: 0;"><polyline points="20 6 9 17 4 12"/></svg>
                            <span style="text-transform: capitalize;">
                                {{ $limit === -1 ? 'Unlimited' : number_format($limit) }} {{ $resource }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Features --}}
                @if ($plan->features->isNotEmpty())
                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                        @foreach ($plan->features->take(4) as $feature)
                            <span style="font-size: 10px; font-weight: 500; padding: 2px 6px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: 3px;">
                                {{ $feature->name }}
                            </span>
                        @endforeach
                        @if ($plan->features->count() > 4)
                            <span style="font-size: 10px; color: var(--color-text-muted); padding: 2px 4px;">
                                +{{ $plan->features->count() - 4 }} more
                            </span>
                        @endif
                    </div>
                @endif
            </button>
        @endforeach
    </div>

    @error('selectedPlanId')
        <p style="text-align: center; font-size: 13px; color: var(--color-danger); margin-bottom: 16px;">{{ $message }}</p>
    @enderror

    {{-- Actions --}}
    <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
        @if ($selectedPlanId)
            <button
                type="button"
                wire:click="choosePlan"
                wire:loading.attr="disabled"
                wire:loading.class="btn-loading"
                class="btn btn-primary"
                style="min-width: 220px; justify-content: center;"
            >
                <span wire:loading.remove>Subscribe and continue</span>
                <span wire:loading>Processing...</span>
            </button>
        @endif

        <button
            type="button"
            wire:click="continueTrial"
            class="btn btn-secondary"
            style="min-width: 220px; justify-content: center; font-size: 13px;"
        >
            Continue on free trial
        </button>
    </div>

</div>