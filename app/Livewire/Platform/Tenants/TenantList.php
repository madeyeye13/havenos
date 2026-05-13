<?php

// app/Livewire/Platform/Tenants/TenantList.php

namespace App\Livewire\Platform\Tenants;

use App\Actions\Platform\ActivateTenantAction;
use App\Actions\Platform\SuspendTenantAction;
use App\Models\Platform\Tenant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.platform')]
#[Title('Churches')]
class TenantList extends Component
{
    use WithPagination;

    // Url attribute keeps search and filter state in the URL
    // so the user can share or bookmark a filtered view
    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $country = '';

    // Tracks which tenant the suspend confirmation modal is for
    public ?string $confirmingSuspendId = null;
    public string $suspensionReason = '';

    // Reset pagination when search or filters change
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function updatedCountry(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function tenants()
    {
        return Tenant::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('slug', 'like', "%{$this->search}%");
                });
            })
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->country, fn($q) => $q->where('country', $this->country))
            ->with(['activeSubscription.plan'])
            ->latest()
            ->paginate(20);
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total'     => Tenant::count(),
            'active'    => Tenant::where('status', 'active')->count(),
            'trial'     => Tenant::where('status', 'trial')->count(),
            'suspended' => Tenant::where('status', 'suspended')->count(),
        ];
    }

    // Opens the suspend confirmation modal for a specific tenant
    public function confirmSuspend(string $tenantId): void
    {
        $this->confirmingSuspendId = $tenantId;
        $this->suspensionReason    = '';
    }

    public function cancelSuspend(): void
    {
        $this->confirmingSuspendId = null;
        $this->suspensionReason    = '';
    }

    public function suspend(SuspendTenantAction $action): void
    {
        $tenant = Tenant::findOrFail($this->confirmingSuspendId);

        $action->execute($tenant, $this->suspensionReason);

        $this->confirmingSuspendId = null;
        $this->suspensionReason    = '';

        $this->dispatch('notify', type: 'success', message: "{$tenant->name} has been suspended.");
    }

    public function activate(string $tenantId, ActivateTenantAction $action): void
    {
        $tenant = Tenant::findOrFail($tenantId);
        $action->execute($tenant);

        $this->dispatch('notify', type: 'success', message: "{$tenant->name} has been activated.");
    }

    public function clearFilters(): void
    {
        $this->search  = '';
        $this->status  = '';
        $this->country = '';
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.platform.tenants.tenant-list');
    }
}