<?php

// app/Livewire/Platform/Tenants/EditTenant.php

namespace App\Livewire\Platform\Tenants;

use App\Actions\Platform\UpdateTenantAction;
use App\Data\TenantData;
use App\Models\Platform\Tenant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.platform')]
#[Title('Edit church')]
class EditTenant extends Component
{
    public Tenant $tenant;

    // Validation rules use 'ignore' on slug unique check
    // so the current tenant's own slug does not trigger a duplicate error
    #[Validate('required|string|min:2|max:100')]
    public string $name = '';

    public string $slug = '';

    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|string|size:2')]
    public string $country = 'NG';

    #[Validate('required|string|size:3')]
    public string $currency = 'NGN';

    #[Validate('required|string')]
    public string $timezone = 'Africa/Lagos';

    public function mount(Tenant $tenant): void
    {
        $this->tenant   = $tenant;
        $this->name     = $tenant->name;
        $this->slug     = $tenant->slug;
        $this->email    = $tenant->email;
        $this->country  = $tenant->country;
        $this->currency = $tenant->currency;
        $this->timezone = $tenant->timezone;
    }

    // Slug validation ignores the current tenant to allow saving without changing it
    protected function rules(): array
    {
        return [
            'name'     => 'required|string|min:2|max:100',
            'slug'     => "required|string|regex:/^[a-z0-9\-]+$/|min:2|max:50|unique:tenants,slug,{$this->tenant->id}",
            'email'    => 'required|email',
            'country'  => 'required|string|size:2',
            'currency' => 'required|string|size:3',
            'timezone' => 'required|string',
        ];
    }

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
            'Africa/Lagos'        => 'Africa/Lagos (WAT, UTC+1)',
            'Africa/Accra'        => 'Africa/Accra (GMT, UTC+0)',
            'Africa/Nairobi'      => 'Africa/Nairobi (EAT, UTC+3)',
            'Africa/Johannesburg' => 'Africa/Johannesburg (SAST, UTC+2)',
            'Europe/London'       => 'Europe/London (GMT/BST)',
            'America/New_York'    => 'America/New_York (EST/EDT)',
            'America/Toronto'     => 'America/Toronto (EST/EDT)',
            'America/Los_Angeles' => 'America/Los_Angeles (PST/PDT)',
        ];
    }

    public function save(UpdateTenantAction $action): void
    {
        $this->validate();

        $action->execute($this->tenant, TenantData::from([
            'name'     => $this->name,
            'slug'     => $this->slug,
            'email'    => $this->email,
            'country'  => $this->country,
            'currency' => $this->currency,
            'timezone' => $this->timezone,
        ]));

        session()->flash('success', 'Church details updated successfully.');

        $this->redirect(route('platform.tenants.show', $this->tenant), navigate: true);
    }

    public function render()
    {
        return view('livewire.platform.tenants.edit-tenant');
    }
}