<?php

// app/Livewire/Platform/Billing/BillingOverview.php

namespace App\Livewire\Platform\Billing;

use App\Models\Platform\Plan;
use App\Models\Platform\Subscription;
use App\Models\Platform\Tenant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Billing')]
class BillingOverview extends Component
{
    #[Computed]
    public function stats(): array
    {
        $activeSubscriptions = Subscription::where('status', 'active')->get();

        // Estimated monthly recurring revenue across all active subscriptions
        $mrr = $activeSubscriptions->sum(function ($sub) {
            if ($sub->billing_cycle === 'yearly') {
                return $sub->plan->price_yearly / 12 / 100;
            }
            return $sub->plan->price_monthly / 100;
        });

        return [
            'mrr'           => $mrr,
            'active'        => $activeSubscriptions->count(),
            'cancelled'     => Subscription::where('status', 'cancelled')->count(),
            'trial_tenants' => Tenant::where('status', 'trial')->count(),
        ];
    }

    #[Computed]
    public function planBreakdown()
    {
        return Plan::withCount([
            'subscriptions as active_count' => fn($q) => $q->where('status', 'active'),
        ])
        ->with('subscriptions')
        ->orderBy('price_monthly')
        ->get();
    }

    #[Computed]
    public function recentSubscriptions()
    {
        return Subscription::with(['tenant', 'plan'])
            ->latest()
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.platform.billing.billing-overview');
    }
}