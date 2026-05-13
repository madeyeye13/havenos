<?php

// app/Livewire/Platform/Billing/ShowSubscription.php

namespace App\Livewire\Platform\Billing;

use App\Actions\Platform\CancelSubscriptionAction;
use App\Actions\Platform\ChangeTenantPlanAction;
use App\Models\Platform\Plan;
use App\Models\Platform\Subscription;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Subscription')]
class ShowSubscription extends Component
{
    public Subscription $subscription;

    public bool   $showChangePlanModal  = false;
    public bool   $showCancelModal      = false;
    public string $newPlanId            = '';
    public string $newBillingCycle      = 'monthly';

    public function mount(Subscription $subscription): void
    {
        $this->subscription = $subscription->load(['tenant', 'plan']);
    }

    #[Computed]
    public function availablePlans()
    {
        return Plan::where('is_active', true)
            ->where('id', '!=', $this->subscription->plan_id)
            ->orderBy('price_monthly')
            ->get();
    }

    public function changePlan(ChangeTenantPlanAction $action): void
    {
        if (! $this->newPlanId) {
            $this->addError('newPlanId', 'Please select a plan.');
            return;
        }

        $newPlan = Plan::findOrFail($this->newPlanId);

        $action->execute(
            tenant:       $this->subscription->tenant,
            newPlan:      $newPlan,
            billingCycle: $this->newBillingCycle,
        );

        $this->showChangePlanModal = false;

        session()->flash('success', "Plan changed to {$newPlan->name}.");
        $this->redirect(route('platform.billing.subscriptions'), navigate: true);
    }

    public function cancel(CancelSubscriptionAction $action): void
    {
        $action->execute($this->subscription);

        $this->subscription->refresh();
        $this->showCancelModal = false;

        $this->dispatch('notify', type: 'success', message: 'Subscription cancelled.');
    }

    public function render()
    {
        return view('livewire.platform.billing.show-subscription');
    }
}