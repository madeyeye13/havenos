<?php

// app/Livewire/Tenant/Onboarding/SelectSubscription.php

namespace App\Livewire\Tenant\Onboarding;

use App\Actions\Platform\ChangeTenantPlanAction;
use App\Models\Platform\Plan;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.onboarding')]
#[Title('Choose your plan')]
class SelectSubscription extends Component
{
    public string $selectedPlanId  = '';
    public string $billingCycle    = 'monthly';
    public bool   $processing      = false;

    public function mount(): void
    {
        $tenant = TenantContext::require();

        // If already on a paid plan skip this step
        $active = $tenant->activeSubscription()->first();
        if ($active && $active->plan->slug !== 'trial') {
            $this->redirect(route('tenant.onboarding.setup'), navigate: true);
            return;
        }

        // Pre-select the trial plan if they are on it
        if ($active) {
            $this->selectedPlanId = $active->plan_id;
        }
    }

    #[Computed]
    public function plans()
    {
        // Show all active non-trial plans on the selection screen
        return Plan::active()
            ->where('slug', '!=', 'trial')
            ->orderBy('price_monthly')
            ->with('features')
            ->get();
    }

    #[Computed]
    public function selectedPlan(): ?Plan
    {
        if (! $this->selectedPlanId) return null;
        return Plan::find($this->selectedPlanId);
    }

    public function selectPlan(string $planId): void
    {
        $this->selectedPlanId = $planId;
    }

    public function continueTrial(): void
    {
        // Skip plan selection — continue on trial
        $this->redirect(route('tenant.onboarding.setup'), navigate: true);
    }

    public function choosePlan(ChangeTenantPlanAction $action): void
    {
        if (! $this->selectedPlanId) {
            $this->addError('selectedPlanId', 'Please select a plan to continue.');
            return;
        }

        $this->processing = true;

        $tenant  = TenantContext::require();
        $plan    = Plan::findOrFail($this->selectedPlanId);

        $action->execute(
            tenant:       $tenant,
            newPlan:      $plan,
            billingCycle: $this->billingCycle,
        );

        $this->redirect(route('tenant.onboarding.setup'), navigate: true);
    }

    public function render()
    {
        return view('livewire.tenant.onboarding.select-subscription');
    }
}