<?php

// app/Livewire/Tenant/Onboarding/SetupWizard.php

namespace App\Livewire\Tenant\Onboarding;

use App\Actions\Tenant\CompleteOnboardingAction;
use App\Actions\Tenant\InviteUserAction;
use App\Actions\Tenant\UpdateTenantProfileAction;
use App\Models\Tenant\Branch;
use App\Support\Enums\Role;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.onboarding')]
#[Title('Set up your church')]
class SetupWizard extends Component
{
    use WithFileUploads;

    // Current step — 1=profile, 2=branch, 3=invite, 4=complete
    public int $step = 1;

    // ── Step 1: Church profile ────────────────────────────────────────────
    public string $churchName    = '';
    public string $churchTagline = '';
    public string $churchPhone   = '';
    public string $churchTimezone = '';
    public string $churchCurrency = '';
    public $logo = null; // uploaded file

    // ── Step 2: First branch (HQ) ─────────────────────────────────────────
    public string $branchName    = '';
    public string $branchCountry = 'NG';
    public string $branchCity    = '';
    public string $branchAddress = '';
    public string $branchTimezone = '';

    // ── Step 3: Invite first admin ────────────────────────────────────────
    public string $inviteEmail = '';
    public string $inviteName  = '';
    public bool   $skipInvite  = false;

    // Tracks completed steps for the progress indicator
    public array $completedSteps = [];

    public function mount(): void
    {
        $tenant = TenantContext::require();

        // Pre-fill from tenant record
        $this->churchName     = $tenant->name;
        $this->churchTimezone = $tenant->timezone;
        $this->churchCurrency = $tenant->currency;

        // If they have already created a branch, skip to step 2
        if ($tenant->branches()->exists()) {
            $this->completedSteps[] = 1;
            $this->completedSteps[] = 2;
            $this->step = 3;
        }
    }

    #[Computed]
    public function tenant()
    {
        return TenantContext::require();
    }

    #[Computed]
    public function countries(): array
    {
        return [
            'NG' => 'Nigeria',
            'GB' => 'United Kingdom',
            'US' => 'United States',
            'CA' => 'Canada',
            'GH' => 'Ghana',
            'ZA' => 'South Africa',
            'KE' => 'Kenya',
            'UG' => 'Uganda',
            'TZ' => 'Tanzania',
            'ZW' => 'Zimbabwe',
        ];
    }

    #[Computed]
    public function timezones(): array
    {
        return [
            'Africa/Lagos'        => 'Africa/Lagos (WAT, UTC+1)',
            'Africa/Accra'        => 'Africa/Accra (GMT, UTC+0)',
            'Africa/Nairobi'      => 'Africa/Nairobi (EAT, UTC+3)',
            'Africa/Johannesburg' => 'Africa/Johannesburg (SAST, UTC+2)',
            'Europe/London'       => 'Europe/London (GMT/BST)',
            'America/New_York'    => 'America/New_York (EST/EDT)',
            'America/Toronto'     => 'America/Toronto (EST/EDT)',
            'America/Los_Angeles' => 'America/Los_Angeles (PST/PDT)',
        ];
    }

    // ── Step navigation ───────────────────────────────────────────────────

    public function saveProfile(UpdateTenantProfileAction $action): void
    {
        $this->validate([
            'churchName'     => 'required|string|min:2|max:100',
            'churchPhone'    => 'nullable|string|max:20',
            'churchTagline'  => 'nullable|string|max:160',
            'churchTimezone' => 'required|string',
            'churchCurrency' => 'required|string|size:3',
            'logo'           => 'nullable|image|max:2048', // 2MB max
        ]);

        $action->execute(
            tenant: $this->tenant,
            data: [
                'name'     => $this->churchName,
                'timezone' => $this->churchTimezone,
                'currency' => $this->churchCurrency,
                'settings' => array_merge($this->tenant->settings ?? [], [
                    'tagline' => $this->churchTagline,
                    'phone'   => $this->churchPhone,
                ]),
            ],
            logo: $this->logo,
        );

        $this->completedSteps[] = 1;
        $this->step = 2;
    }

    public function saveBranch(): void
{
    $this->validate([
        'branchName'     => 'required|string|min:2|max:100',
        'branchCountry'  => 'required|string|size:2',
        'branchCity'     => 'nullable|string|max:100',
        'branchAddress'  => 'nullable|string|max:255',
        'branchTimezone' => 'nullable|string',
    ]);

    $tenant = $this->tenant;

    // Generate a unique slug within this tenant's scope.
    // If "grace-chapel" already exists for this tenant,
    // it tries "grace-chapel-2", "grace-chapel-3" and so on.
    $baseSlug = str($this->branchName)->slug()->toString();
    $slug     = $baseSlug;
    $counter  = 2;

    while (
        Branch::where('tenant_id', $tenant->id)
               ->where('slug', $slug)
               ->exists()
    ) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    Branch::create([
        'tenant_id'  => $tenant->id,
        'name'       => $this->branchName,
        'slug'       => $slug,
        'type'       => 'hq',
        'country'    => $this->branchCountry,
        'city'       => $this->branchCity,
        'address'    => $this->branchAddress,
        'timezone'   => $this->branchTimezone ?: $tenant->timezone,
        'currency'   => $tenant->currency,
        'is_active'  => true,
    ]);

    $this->completedSteps[] = 2;
    $this->step = 3;
}

    public function sendInvite(InviteUserAction $action): void
    {
        if ($this->skipInvite) {
            $this->finishSetup(app(CompleteOnboardingAction::class));
            return;
        }

        $this->validate([
            'inviteEmail' => 'required|email',
            'inviteName'  => 'nullable|string|max:100',
        ]);

        $action->execute(
            email:  $this->inviteEmail,
            role:   Role::HQ_ADMIN,
            name:   $this->inviteName ?: null,
        );

        $this->finishSetup(app(CompleteOnboardingAction::class));
    }

    public function skipInviteStep(CompleteOnboardingAction $action): void
    {
        $this->finishSetup($action);
    }

    private function finishSetup(CompleteOnboardingAction $action): void
    {
        $action->execute($this->tenant);

        $this->completedSteps[] = 3;
        $this->step = 4;
    }

    public function goBack(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function render()
    {
        return view('livewire.tenant.onboarding.setup-wizard');
    }
}