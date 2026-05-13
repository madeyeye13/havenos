<?php

// app/Livewire/Platform/Tenants/CreateTenant.php

namespace App\Livewire\Platform\Tenants;

use App\Actions\Platform\CreateTenantAction;
use App\Data\TenantData;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Add church')]
class CreateTenant extends Component
{
    #[Validate('required|string|min:2|max:100')]
    public string $name = '';

    #[Validate('required|string|regex:/^[a-z0-9\-]+$/|unique:tenants,slug|min:2|max:50')]
    public string $slug = '';

    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|string|size:2')]
    public string $country = 'NG';

    #[Validate('required|string|size:3')]
    public string $currency = 'NGN';

    #[Validate('required|string')]
    public string $timezone = 'Africa/Lagos';

    // Whether the slug has been manually edited by the user.
    // If not, it auto-generates from the name as they type.
    public bool $slugManuallyEdited = false;

    // Auto-generate slug from name unless the user has typed their own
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

    // Countries dropdown
    #[Computed]
    public function countries(): array
    {
        return [
            'NG' => 'Nigeria',
            'GB' => 'United Kingdom',
            'US' => 'United States',
            'CA' => 'Canada',
            'GH' => 'Ghana',
            'ZA' => 'South Africa',
            'KE' => 'Kenya',
            'UG' => 'Uganda',
            'TZ' => 'Tanzania',
            'ZW' => 'Zimbabwe',
        ];
    }

    #[Computed]
    public function currencies(): array
    {
        return [
            'NGN' => 'Nigerian Naira (₦)',
            'GBP' => 'British Pound (£)',
            'USD' => 'US Dollar ($)',
            'CAD' => 'Canadian Dollar (CA$)',
            'GHS' => 'Ghanaian Cedi (₵)',
            'ZAR' => 'South African Rand (R)',
            'KES' => 'Kenyan Shilling (KSh)',
        ];
    }

    #[Computed]
    public function timezones(): array
    {
        return [
            'Africa/Lagos'      => 'Africa/Lagos (WAT, UTC+1)',
            'Africa/Accra'      => 'Africa/Accra (GMT, UTC+0)',
            'Africa/Nairobi'    => 'Africa/Nairobi (EAT, UTC+3)',
            'Africa/Johannesburg' => 'Africa/Johannesburg (SAST, UTC+2)',
            'Europe/London'     => 'Europe/London (GMT/BST)',
            'America/New_York'  => 'America/New_York (EST/EDT)',
            'America/Toronto'   => 'America/Toronto (EST/EDT)',
            'America/Los_Angeles' => 'America/Los_Angeles (PST/PDT)',
        ];
    }

    public function create(CreateTenantAction $action): void
    {
        $this->validate();

        $tenant = $action->execute(TenantData::from([
            'name'     => $this->name,
            'slug'     => $this->slug,
            'email'    => $this->email,
            'country'  => $this->country,
            'currency' => $this->currency,
            'timezone' => $this->timezone,
        ]));

        session()->flash('success', "Church '{$tenant->name}' has been registered on HavenOS.");

        $this->redirect(route('platform.tenants.show', $tenant), navigate: true);
    }

    public function render()
    {
        return view('livewire.platform.tenants.create-tenant');
    }
}