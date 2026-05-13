<?php

// app/Livewire/Platform/Plans/PlanList.php

namespace App\Livewire\Platform\Plans;

use App\Actions\Platform\DeletePlanAction;
use App\Models\Platform\Plan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Plans')]
class PlanList extends Component
{
    public ?string $confirmingDeleteId = null;

    #[Computed]
    public function plans()
    {
        return Plan::withCount('subscriptions')
            ->with('features')
            ->orderBy('price_monthly')
            ->get();
    }

    public function confirmDelete(string $planId): void
    {
        $this->confirmingDeleteId = $planId;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
    }

    public function delete(DeletePlanAction $action): void
    {
        $plan = Plan::findOrFail($this->confirmingDeleteId);

        try {
            $action->execute($plan);
            $this->confirmingDeleteId = null;
            $this->dispatch('notify', type: 'success', message: "Plan '{$plan->name}' deleted.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->confirmingDeleteId = null;
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
        }
    }

    public function toggleActive(string $planId): void
    {
        $plan = Plan::findOrFail($planId);
        $plan->update(['is_active' => ! $plan->is_active]);

        $status = $plan->fresh()->is_active ? 'activated' : 'deactivated';
        $this->dispatch('notify', type: 'success', message: "Plan '{$plan->name}' {$status}.");
    }

    public function render()
    {
        return view('livewire.platform.plans.plan-list');
    }
}