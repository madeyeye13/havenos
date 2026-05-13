<?php

// app/Livewire/Platform/Plans/EditPlan.php

namespace App\Livewire\Platform\Plans;

use App\Actions\Platform\CreateFeatureAction;
use App\Actions\Platform\UpdatePlanAction;
use App\Models\Platform\Feature;
use App\Models\Platform\Plan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Edit plan')]
class EditPlan extends Component
{
    public Plan $plan;

    public string $name         = '';
    public string $slug         = '';
    public int    $priceMonthly = 0;
    public int    $priceYearly  = 0;
    public string $currency     = 'NGN';
    public bool   $isActive     = true;
    public int    $limitBranches = 1;
    public int    $limitMembers  = 100;
    public int    $limitUsers    = 5;
    public array  $selectedFeatures = [];

    // New feature fields — modal open/close is handled by Alpine only
    public string $newFeatureKey  = '';
    public string $newFeatureName = '';
    public string $newFeatureDesc = '';

    public function mount(Plan $plan): void
    {
        $this->plan          = $plan;
        $this->name          = $plan->name;
        $this->slug          = $plan->slug;
        $this->priceMonthly  = $plan->price_monthly;
        $this->priceYearly   = $plan->price_yearly;
        $this->currency      = $plan->currency;
        $this->isActive      = $plan->is_active;
        $this->limitBranches = $plan->limits['branches'] ?? 1;
        $this->limitMembers  = $plan->limits['members']  ?? 100;
        $this->limitUsers    = $plan->limits['users']    ?? 5;
        $this->selectedFeatures = $plan->features->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();
    }

    protected function rules(): array
    {
        return [
            'name'         => 'required|string|min:2|max:100',
            'slug'         => "required|string|regex:/^[a-z0-9\-]+$/|unique:plans,slug,{$this->plan->id}",
            'priceMonthly' => 'required|integer|min:0',
            'priceYearly'  => 'required|integer|min:0',
        ];
    }

    #[Computed]
    public function availableFeatures()
    {
        return Feature::orderBy('name')->get();
    }

    public function updatedNewFeatureName(string $value): void
    {
        $this->newFeatureKey = str($value)
            ->lower()
            ->replaceMatches('/[^a-z0-9\s\_]/', '')
            ->replaceMatches('/[\s]+/', '_')
            ->trim('_')
            ->toString();
    }

    public function addFeature(CreateFeatureAction $action): void
    {
        $this->validate([
            'newFeatureKey'  => 'required|string|unique:features,key|regex:/^[a-z0-9\_]+$/',
            'newFeatureName' => 'required|string|min:2|max:100',
            'newFeatureDesc' => 'nullable|string|max:255',
        ]);

        $feature = $action->execute(
            key:         $this->newFeatureKey,
            name:        $this->newFeatureName,
            description: $this->newFeatureDesc ?: null,
        );

        $this->selectedFeatures[] = (string) $feature->id;

        $this->newFeatureKey  = '';
        $this->newFeatureName = '';
        $this->newFeatureDesc = '';

        unset($this->availableFeatures);

        // Tell Alpine to close the modal — no Livewire state needed for this
        $this->dispatch('close-feature-modal');
        $this->dispatch('notify', type: 'success', message: "Feature '{$feature->name}' created and selected.");
    }

    public function save(UpdatePlanAction $action): void
    {
        $this->validate();

        $action->execute(
            plan: $this->plan,
            data: [
                'name'          => $this->name,
                'slug'          => $this->slug,
                'price_monthly' => $this->priceMonthly,
                'price_yearly'  => $this->priceYearly,
                'currency'      => $this->currency,
                'is_active'     => $this->isActive,
                'limits'        => [
                    'branches' => $this->limitBranches,
                    'members'  => $this->limitMembers,
                    'users'    => $this->limitUsers,
                ],
            ],
            featureIds: $this->selectedFeatures,
        );

        session()->flash('success', "Plan '{$this->name}' updated.");
        $this->redirect(route('platform.plans.show', $this->plan), navigate: true);
    }

    public function render()
    {
        return view('livewire.platform.plans.edit-plan');
    }
}