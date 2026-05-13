<?php

// app/Actions/Platform/CreatePlanAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Feature;
use App\Models\Platform\Plan;
use Illuminate\Support\Facades\DB;

final class CreatePlanAction
{
    public function execute(array $data, array $featureIds = []): Plan
    {
        return DB::transaction(function () use ($data, $featureIds) {

            $plan = Plan::create([
                'name'          => $data['name'],
                'slug'          => $data['slug'],
                'price_monthly' => $data['price_monthly'],
                'price_yearly'  => $data['price_yearly'],
                'currency'      => $data['currency'] ?? 'NGN',
                'limits'        => $data['limits'] ?? [],
                'is_active'     => $data['is_active'] ?? true,
            ]);

            if (! empty($featureIds)) {
                $plan->features()->sync($featureIds);
            }

            return $plan;
        });
    }
}