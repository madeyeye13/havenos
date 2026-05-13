<?php

// app/Livewire/Platform/Dashboard.php

namespace App\Livewire\Platform;

use App\Models\Platform\Tenant;
use App\Models\Platform\Subscription;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    // Quick stats shown on the platform overview
    #[Computed]
    public function stats(): array
    {
        return [
            [
                'label'  => 'Total churches',
                'value'  => Tenant::count(),
                'change' => null,
            ],
            [
                'label'  => 'Active subscriptions',
                'value'  => Subscription::active()->count(),
                'change' => null,
            ],
            [
                'label'  => 'Trial accounts',
                'value'  => Tenant::where('status', 'trial')->count(),
                'change' => null,
            ],
            [
                'label'  => 'Suspended',
                'value'  => Tenant::where('status', 'suspended')->count(),
                'change' => null,
            ],
        ];
    }

    // The 10 most recently registered churches
    #[Computed]
    public function recentTenants()
    {
        return Tenant::with('activeSubscription.plan')
            ->latest()
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.platform.dashboard');
    }
}