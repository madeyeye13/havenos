<?php

// app/Livewire/Platform/Plans/CreatePlan.php

namespace App\Livewire\Platform\Plans;

use App\Actions\Platform\CreateFeatureAction;
use App\Actions\Platform\CreatePlanAction;
use App\Models\Platform\Feature;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Create plan')]
class CreatePlan extends Component
{
    public string $name          = '';
    public string $slug          = '';
    public int    $priceMonthly  = 0;
    public int    $priceYearly   = 0;
    public string $currency      = 'NGN';
    public bool   $isActive      = true;
    public int    $limitBranches = 1;
    public int    $limitMembers  = 100;
    public int    $limitUsers    = 5;
    public array  $selectedFeatures = [];

    // New feature fields — modal open/close is handled by Alpine only
    public string $newFeatureKey  = '';
    public string $newFeatureName = '';
    public string $newFeatureDesc = '';

    public bool $slugManuallyEdited = false;

    protected function rules(): array
    {
        return [
            'name'         => 'required|string|min:2|max:100',
            'slug'         => 'required|string|regex:/^[a-z0-9\-]+$/|unique:plans,slug|min:2|max:50',
            'priceMonthly' => 'required|integer|min:0',
            'priceYearly'  => 'required|integer|min:0',
        ];
    }

    public function updatedName(string $value): void
    {
        if (! $this->slugManuallyEdited) {
            $this->slug = str($value)
                ->lower()
                ->replaceMatches('/[^a-z0-9\s\-]/', '')
                ->replaceMatches('/[\s]+/', '-')
                ->trim('-')
                ->toString();
        }
    }

    public function updatedSlug(): void
    {
        $this->slugManuallyEdited = true;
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

    public function create(CreatePlanAction $action): void
    {
        $this->validate();

        $plan = $action->execute(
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

        session()->flash('success', "Plan '{$plan->name}' created successfully.");
        $this->redirect(route('platform.plans.show', $plan), navigate: true);
    }

    public function render()
    {
        return view('livewire.platform.plans.create-plan');
    }
}