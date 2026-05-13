<?php

// app/Livewire/Platform/Billing/SubscriptionList.php

namespace App\Livewire\Platform\Billing;

use App\Models\Platform\Subscription;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.platform')]
#[Title('Subscriptions')]
class SubscriptionList extends Component
{
    use WithPagination;

    #[Url]
    public string $status = '';

    #[Url(as: 'q')]
    public string $search = '';

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedStatus(): void { $this->resetPage(); }

    #[Computed]
    public function subscriptions()
    {
        return Subscription::with(['tenant', 'plan'])
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->search, function ($q) {
                $q->whereHas('tenant', fn($tq) =>
                    $tq->where('name', 'like', "%{$this->search}%")
                       ->orWhere('email', 'like', "%{$this->search}%")
                );
            })
            ->latest()
            ->paginate(20);
    }

    public function render()
    {
        return view('livewire.platform.billing.subscription-list');
    }
}