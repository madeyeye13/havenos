<?php

// app/Livewire/Platform/Plans/ShowPlan.php

namespace App\Livewire\Platform\Plans;

use App\Models\Platform\Plan;
use App\Models\Platform\Subscription;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.platform')]
#[Title('Plan details')]
class ShowPlan extends Component
{
    use WithPagination;

    public Plan $plan;

    public function mount(Plan $plan): void
    {
        $this->plan = $plan;
    }

    #[Computed]
    public function subscriptions()
    {
        return Subscription::with('tenant')
            ->where('plan_id', $this->plan->id)
            ->where('status', 'active')
            ->latest()
            ->paginate(15);
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'active'    => Subscription::where('plan_id', $this->plan->id)->where('status', 'active')->count(),
            'cancelled' => Subscription::where('plan_id', $this->plan->id)->where('status', 'cancelled')->count(),
            'revenue'   => Subscription::where('plan_id', $this->plan->id)
                ->where('status', 'active')
                ->count() * ($this->plan->price_monthly / 100),
        ];
    }

    public function render()
    {
        return view('livewire.platform.plans.show-plan');
    }
}