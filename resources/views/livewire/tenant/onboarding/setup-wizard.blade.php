{{--
    resources/views/livewire/tenant/onboarding/setup-wizard.blade.php

    Steps: 1=Profile, 2=First Branch, 3=Invite Admin, 4=Complete
    Progress bar at top. No sidebar. Clean focused flow.
    Each step transitions instantly — Alpine controls step visibility.
--}}

<div>
    {{-- ── Progress bar ──────────────────────────────────────────────────── --}}
    <div style="
        position: sticky;
        top: 56px;
        z-index: 30;
        background: var(--color-surface);
        border-bottom: 1px solid var(--color-border);
        padding: 0 24px;
    ">
        <div style="max-width: 640px; margin: 0 auto; padding: 20px 0;">

            {{-- Step labels --}}
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                @foreach ([
                    ['num' => 1, 'label' => 'Church profile'],
                    ['num' => 2, 'label' => 'First branch'],
                    ['num' => 3, 'label' => 'Invite admin'],
                    ['num' => 4, 'label' => 'Complete'],
                ] as $s)
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="
                            width: 24px;
                            height: 24px;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 11px;
                            font-weight: 700;
                            flex-shrink: 0;
                            {{ in_array($s['num'], $completedSteps)
                                ? 'background: var(--color-success); color: #fff;'
                                : ($step === $s['num']
                                    ? 'background: var(--color-primary); color: #fff;'
                                    : 'background: var(--color-surface-raised); color: var(--color-text-muted);')
                            }}
                        ">
                            @if (in_array($s['num'], $completedSteps))
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            @else
                                {{ $s['num'] }}
                            @endif
                        </div>
                        <span style="
                            font-size: 12px;
                            font-weight: 500;
                            display: none;
                            {{ $step === $s['num'] ? 'color: var(--color-text-primary);' : 'color: var(--color-text-muted);' }}
                        "
                        class="sm:inline"
                        >{{ $s['label'] }}</span>
                    </div>

                    {{-- Connector line between steps --}}
                    @if ($s['num'] < 4)
                        <div style="flex: 1; height: 1px; background: {{ in_array($s['num'], $completedSteps) ? 'var(--color-success)' : 'var(--color-border)' }}; margin: 0 8px;"></div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Step content ──────────────────────────────────────────────────── --}}
    <div style="max-width: 640px; margin: 0 auto; padding: 40px 24px 80px;">

        {{-- ────────────────────────────────────────────────────────────── --}}
        {{-- STEP 1 — Church profile                                        --}}
        {{-- ────────────────────────────────────────────────────────────── --}}
        @if ($step === 1)
            <div>
                <div style="margin-bottom: 32px;">
                    <h1 style="font-family: var(--font-heading); font-size: 26px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em; margin-bottom: 8px;">
                        Tell us about your church
                    </h1>
                    <p style="font-size: 14px; color: var(--color-text-muted); line-height: 1.6;">
                        This information will appear on your church dashboard and member communications.
                    </p>
                </div>

                <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; margin-bottom: 20px;">

                    {{-- Logo upload --}}
                    <div style="margin-bottom: 24px;">
                        <label style="font-size: 13px; font-weight: 500; color: var(--color-text-secondary); display: block; margin-bottom: 10px;">
                            Church logo <span style="color: var(--color-text-muted); font-weight: 400;">(optional)</span>
                        </label>
                        <div style="display: flex; align-items: center; gap: 16px;">
                            {{-- Preview --}}
                            <div style="
                                width: 64px;
                                height: 64px;
                                border-radius: var(--radius-lg);
                                border: 2px dashed var(--color-border);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                overflow: hidden;
                                background: var(--color-surface-raised);
                                flex-shrink: 0;
                            ">
                                @if ($logo)
                                    <img src="{{ $logo->temporaryUrl() }}" alt="Logo preview" style="width: 100%; height: 100%; object-fit: cover;" />
                                @elseif ($this->tenant->logo)
                                    <img src="{{ Storage::url($this->tenant->logo) }}" alt="Current logo" style="width: 100%; height: 100%; object-fit: cover;" />
                                @else
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" style="color: var(--color-text-muted);"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                @endif
                            </div>
                            <div>
                                <label
                                    for="logo"
                                    style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 500; color: var(--color-primary); cursor: pointer; padding: 6px 12px; background: var(--color-primary-subtle); border-radius: var(--radius-md); border: none;"
                                >
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    Upload logo
                                </label>
                                <input wire:model="logo" type="file" id="logo" accept="image/*" class="sr-only" />
                                <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 6px;">PNG, JPG up to 2MB</p>
                            </div>
                        </div>
                        @error('logo') <p class="form-error" style="margin-top: 8px;">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="churchName" class="form-label">Church name <span style="color: var(--color-danger);">*</span></label>
                        <input wire:model="churchName" type="text" id="churchName" class="input @error('churchName') input-error @enderror" placeholder="e.g. Grace Chapel International" style="font-size: 13px;" required />
                        @error('churchName') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="churchTagline" class="form-label">
                            Tagline <span style="color: var(--color-text-muted); font-weight: 400;">(optional)</span>
                        </label>
                        <input wire:model="churchTagline" type="text" id="churchTagline" class="input" placeholder="e.g. Building lives, transforming communities" style="font-size: 13px;" maxlength="160" />
                        <p class="form-hint">Shown on your member portal. Max 160 characters.</p>
                    </div>

                    <div class="form-group mb-4">
                        <label for="churchPhone" class="form-label">
                            Phone <span style="color: var(--color-text-muted); font-weight: 400;">(optional)</span>
                        </label>
                        <input wire:model="churchPhone" type="tel" id="churchPhone" class="input" placeholder="+234 800 000 0000" style="font-size: 13px;" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="form-group mb-0">
                            <label for="churchTimezone" class="form-label">Timezone <span style="color: var(--color-danger);">*</span></label>
                            <select wire:model="churchTimezone" id="churchTimezone" class="input select @error('churchTimezone') input-error @enderror" style="font-size: 13px;">
                                @foreach ($this->timezones as $tz => $label)
                                    <option value="{{ $tz }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('churchTimezone') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="churchCurrency" class="form-label">Currency <span style="color: var(--color-danger);">*</span></label>
                            <select wire:model="churchCurrency" id="churchCurrency" class="input select @error('churchCurrency') input-error @enderror" style="font-size: 13px;">
                                <option value="NGN">Nigerian Naira (₦)</option>
                                <option value="GBP">British Pound (£)</option>
                                <option value="USD">US Dollar ($)</option>
                                <option value="CAD">Canadian Dollar (CA$)</option>
                                <option value="GHS">Ghanaian Cedi (₵)</option>
                                <option value="ZAR">South African Rand (R)</option>
                                <option value="KES">Kenyan Shilling (KSh)</option>
                            </select>
                            @error('churchCurrency') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button
                        type="button"
                        wire:click="saveProfile"
                        wire:loading.attr="disabled"
                        wire:loading.class="btn-loading"
                        class="btn btn-primary"
                        style="min-width: 160px; justify-content: center;"
                    >
                        <span wire:loading.remove wire:target="saveProfile">Save and continue</span>
                        <span wire:loading wire:target="saveProfile">Saving...</span>
                    </button>
                </div>
            </div>
        @endif

        {{-- ────────────────────────────────────────────────────────────── --}}
        {{-- STEP 2 — First branch (HQ)                                     --}}
        {{-- ────────────────────────────────────────────────────────────── --}}
        @if ($step === 2)
            <div>
                <div style="margin-bottom: 32px;">
                    <h1 style="font-family: var(--font-heading); font-size: 26px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em; margin-bottom: 8px;">
                        Create your headquarters
                    </h1>
                    <p style="font-size: 14px; color: var(--color-text-muted); line-height: 1.6;">
                        Your first branch is always your HQ. You can add more branches after setup is complete.
                    </p>
                </div>

                <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; margin-bottom: 20px;">

                    {{-- HQ badge --}}
                    <div style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; background: var(--color-primary-subtle); border-radius: var(--radius-sm); margin-bottom: 24px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="color: var(--color-primary);"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span style="font-size: 12px; font-weight: 600; color: var(--color-primary);">Headquarters branch</span>
                    </div>

                    <div class="form-group mb-4">
                        <label for="branchName" class="form-label">Branch name <span style="color: var(--color-danger);">*</span></label>
                        <input wire:model="branchName" type="text" id="branchName" class="input @error('branchName') input-error @enderror" placeholder="e.g. Grace Chapel — Lagos HQ" style="font-size: 13px;" required />
                        @error('branchName') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div class="form-group mb-0">
                            <label for="branchCountry" class="form-label">Country <span style="color: var(--color-danger);">*</span></label>
                            <select wire:model="branchCountry" id="branchCountry" class="input select @error('branchCountry') input-error @enderror" style="font-size: 13px;">
                                @foreach ($this->countries as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('branchCountry') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="branchCity" class="form-label">
                                City <span style="color: var(--color-text-muted); font-weight: 400;">(optional)</span>
                            </label>
                            <input wire:model="branchCity" type="text" id="branchCity" class="input" placeholder="e.g. Lagos" style="font-size: 13px;" />
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="branchAddress" class="form-label">
                            Address <span style="color: var(--color-text-muted); font-weight: 400;">(optional)</span>
                        </label>
                        <input wire:model="branchAddress" type="text" id="branchAddress" class="input" placeholder="e.g. 15 Broad Street, Lagos Island" style="font-size: 13px;" />
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <button
                        type="button"
                        wire:click="goBack"
                        class="btn btn-secondary"
                        style="font-size: 13px;"
                    >
                        Back
                    </button>
                    <button
                        type="button"
                        wire:click="saveBranch"
                        wire:loading.attr="disabled"
                        wire:loading.class="btn-loading"
                        class="btn btn-primary"
                        style="min-width: 160px; justify-content: center;"
                    >
                        <span wire:loading.remove wire:target="saveBranch">Save and continue</span>
                        <span wire:loading wire:target="saveBranch">Saving...</span>
                    </button>
                </div>
            </div>
        @endif

        {{-- ────────────────────────────────────────────────────────────── --}}
        {{-- STEP 3 — Invite first admin user                               --}}
        {{-- ────────────────────────────────────────────────────────────── --}}
        @if ($step === 3)
            <div>
                <div style="margin-bottom: 32px;">
                    <h1 style="font-family: var(--font-heading); font-size: 26px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em; margin-bottom: 8px;">
                        Invite your team
                    </h1>
                    <p style="font-size: 14px; color: var(--color-text-muted); line-height: 1.6;">
                        Invite another admin to help manage the church. You can invite more people from the settings panel later.
                    </p>
                </div>

                <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; margin-bottom: 20px;">

                    <div class="form-group mb-4">
                        <label for="inviteEmail" class="form-label">
                            Email address <span style="color: var(--color-danger);">*</span>
                        </label>
                        <input
                            wire:model="inviteEmail"
                            type="email"
                            id="inviteEmail"
                            class="input @error('inviteEmail') input-error @enderror"
                            placeholder="admin@yourchurch.org"
                            style="font-size: 13px;"
                            :disabled="$wire.skipInvite"
                        />
                        @error('inviteEmail') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="inviteName" class="form-label">
                            Name <span style="color: var(--color-text-muted); font-weight: 400;">(optional)</span>
                        </label>
                        <input
                            wire:model="inviteName"
                            type="text"
                            id="inviteName"
                            class="input"
                            placeholder="e.g. Pastor John"
                            style="font-size: 13px;"
                            :disabled="$wire.skipInvite"
                        />
                    </div>

                    {{-- Role info --}}
                    <div style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: var(--color-surface-raised); border-radius: var(--radius-md);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="color: var(--color-text-muted); flex-shrink: 0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <p style="font-size: 12px; color: var(--color-text-muted); line-height: 1.5;">
                            This person will be invited as <strong style="color: var(--color-text-secondary);">HQ Admin</strong> — they will have full access to manage the church. You can change their role later.
                        </p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <button type="button" wire:click="goBack" class="btn btn-secondary" style="font-size: 13px;">
                        Back
                    </button>

                    <div style="display: flex; align-items: center; gap: 10px;">
                        <button
                            type="button"
                            wire:click="skipInviteStep"
                            class="btn btn-secondary"
                            style="font-size: 13px;"
                        >
                            Skip for now
                        </button>
                        <button
                            type="button"
                            wire:click="sendInvite"
                            wire:loading.attr="disabled"
                            wire:loading.class="btn-loading"
                            class="btn btn-primary"
                            style="min-width: 160px; justify-content: center;"
                        >
                            <span wire:loading.remove wire:target="sendInvite">Send invite</span>
                            <span wire:loading wire:target="sendInvite">Sending...</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- ────────────────────────────────────────────────────────────── --}}
        {{-- STEP 4 — Complete                                              --}}
        {{-- ────────────────────────────────────────────────────────────── --}}
        @if ($step === 4)
            <div style="text-align: center; padding: 40px 0;">

                {{-- Success animation --}}
                <div style="
                    width: 72px;
                    height: 72px;
                    background: var(--color-success-subtle);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 24px;
                ">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="color: var(--color-success);">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>

                <h1 style="font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.02em; margin-bottom: 12px;">
                    You are all set!
                </h1>
                <p style="font-size: 15px; color: var(--color-text-muted); max-width: 420px; margin: 0 auto 40px; line-height: 1.7;">
                    Your church is ready on HavenOS. Head to your dashboard to start managing members, attendance, and finances.
                </p>

                {{-- Summary --}}
                <div style="
                    background: var(--color-surface);
                    border: 1px solid var(--color-border);
                    border-radius: var(--radius-lg);
                    padding: 24px;
                    text-align: left;
                    margin-bottom: 32px;
                ">
                    <h2 style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--color-text-secondary); margin-bottom: 16px;">
                        What was set up
                    </h2>

                    @foreach ([
                        ['icon' => 'check', 'text' => 'Church profile created — ' . $this->tenant->name],
                        ['icon' => 'check', 'text' => 'Headquarters branch created'],
                        ['icon' => 'check', 'text' => $inviteEmail ? "Invitation sent to {$inviteEmail}" : 'You can invite team members from settings'],
                        ['icon' => 'check', 'text' => $this->tenant->activeSubscription ? "Subscribed to {$this->tenant->activeSubscription->plan->name} plan" : '30-day free trial active'],
                    ] as $item)
                        <div style="display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--color-border);">
                            <div style="width: 20px; height: 20px; background: var(--color-success-subtle); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true" style="color: var(--color-success);"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <p style="font-size: 13px; color: var(--color-text-primary);">{{ $item['text'] }}</p>
                        </div>
                    @endforeach
                </div>

                <a
                    href="{{ route('tenant.dashboard') }}"
                    class="btn btn-primary"
                    style="min-width: 220px; justify-content: center; font-size: 15px; height: 52px;"
                >
                    Go to dashboard
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        @endif

    </div>
</div>