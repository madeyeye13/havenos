<?php

// app/Livewire/Platform/Tenants/ShowTenant.php

namespace App\Livewire\Platform\Tenants;

use App\Actions\Platform\ActivateTenantAction;
use App\Actions\Platform\DeleteTenantAction;
use App\Actions\Platform\SuspendTenantAction;
use App\Models\Platform\Tenant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Church details')]
class ShowTenant extends Component
{
    public Tenant $tenant;

    // Suspend modal state
    public bool $showSuspendModal   = false;
    public bool $showDeleteModal    = false;
    public string $suspensionReason = '';

    public function mount(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'branches'    => $this->tenant->branches()->count(),
            'members'     => $this->tenant->branches()
                ->withCount('members')
                ->get()
                ->sum('members_count'),
            'users'       => $this->tenant->users()->count(),
            'departments' => \App\Models\Tenant\Department::where('tenant_id', $this->tenant->id)->count(),
        ];
    }

    #[Computed]
    public function branches()
    {
        return $this->tenant->branches()->latest()->get();
    }

    public function suspend(SuspendTenantAction $action): void
    {
        $action->execute($this->tenant, $this->suspensionReason);

        $this->tenant->refresh();
        $this->showSuspendModal = false;
        $this->suspensionReason = '';

        $this->dispatch('notify', type: 'success', message: "{$this->tenant->name} has been suspended.");
    }

    public function activate(ActivateTenantAction $action): void
    {
        $action->execute($this->tenant);
        $this->tenant->refresh();

        $this->dispatch('notify', type: 'success', message: "{$this->tenant->name} has been activated.");
    }

    public function delete(DeleteTenantAction $action): void
    {
        $name = $this->tenant->name;
        $action->execute($this->tenant);

        session()->flash('success', "{$name} has been deleted.");
        $this->redirect(route('platform.tenants.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.platform.tenants.show-tenant');
    }
}