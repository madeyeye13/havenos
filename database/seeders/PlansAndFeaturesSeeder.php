<?php

// database/seeders/PlansAndFeaturesSeeder.php
namespace Database\Seeders;

use App\Models\Platform\Feature;
use App\Models\Platform\Plan;
use Illuminate\Database\Seeder;

class PlansAndFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPlans();
        $this->seedFeatures();
        $this->attachFeaturesToPlans();
    }

    private function seedPlans(): void
    {
        $plans = [
            [
                'name'          => 'Trial',
                'slug'          => 'trial',
                'price_monthly' => 0,
                'price_yearly'  => 0,
                'currency'      => 'NGN',
                'limits'        => [
                    'branches' => 1,
                    'members'  => 100,
                    'users'    => 5,
                ],
                'is_active'     => true,
            ],
            [
                'name'          => 'Starter',
                'slug'          => 'starter',
                'price_monthly' => 1500000,
                'price_yearly'  => 15000000,
                'currency'      => 'NGN',
                'limits'        => [
                    'branches' => 3,
                    'members'  => 500,
                    'users'    => 20,
                ],
                'is_active'     => true,
            ],
            [
                'name'          => 'Growth',
                'slug'          => 'growth',
                'price_monthly' => 3500000,
                'price_yearly'  => 35000000,
                'currency'      => 'NGN',
                'limits'        => [
                    'branches' => 10,
                    'members'  => 2000,
                    'users'    => 50,
                ],
                'is_active'     => true,
            ],
            [
                'name'          => 'Enterprise',
                'slug'          => 'enterprise',
                'price_monthly' => 8000000,
                'price_yearly'  => 80000000,
                'currency'      => 'NGN',
                'limits'        => [
                    'branches' => -1,
                    'members'  => -1,
                    'users'    => -1,
                ],
                'is_active'     => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::firstOrCreate(['slug' => $plan['slug']], $plan);
        }
    }

    private function seedFeatures(): void
    {
        $features = [
            ['key' => 'sms_broadcast',    'name' => 'SMS Broadcast'],
            ['key' => 'email_broadcast',  'name' => 'Email Broadcast'],
            ['key' => 'bulk_import',      'name' => 'Bulk Member Import'],
            ['key' => 'finance_export',   'name' => 'Finance Export'],
            ['key' => 'api_access',       'name' => 'API Access'],
            ['key' => 'custom_domain',    'name' => 'Custom Domain'],
            ['key' => 'communication',    'name' => 'Communication Hub'],
            ['key' => 'advanced_reports', 'name' => 'Advanced Reports'],
            ['key' => 'multi_branch',     'name' => 'Multi-Branch Management'],
            ['key' => 'whatsapp',         'name' => 'WhatsApp Integration'],
        ];

        foreach ($features as $feature) {
            Feature::firstOrCreate(['key' => $feature['key']], $feature);
        }
    }

    private function attachFeaturesToPlans(): void
    {
        $starter    = Plan::where('slug', 'starter')->first();
        $growth     = Plan::where('slug', 'growth')->first();
        $enterprise = Plan::where('slug', 'enterprise')->first();

        $starter?->features()->syncWithoutDetaching(
            Feature::whereIn('key', [
                'email_broadcast',
                'bulk_import',
                'communication',
                'multi_branch',
            ])->pluck('id')
        );

        $growth?->features()->syncWithoutDetaching(
            Feature::whereIn('key', [
                'sms_broadcast',
                'email_broadcast',
                'bulk_import',
                'finance_export',
                'custom_domain',
                'communication',
                'advanced_reports',
                'multi_branch',
            ])->pluck('id')
        );

        $enterprise?->features()->syncWithoutDetaching(
            Feature::pluck('id')
        );
    }
}