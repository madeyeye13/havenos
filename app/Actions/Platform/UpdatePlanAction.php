<?php

// app/Actions/Platform/UpdatePlanAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Plan;
use Illuminate\Support\Facades\DB;

final class UpdatePlanAction
{
    public function execute(Plan $plan, array $data, array $featureIds = []): Plan
    {
        return DB::transaction(function () use ($plan, $data, $featureIds) {

            $plan->update([
                'name'          => $data['name'],
                'slug'          => $data['slug'],
                'price_monthly' => $data['price_monthly'],
                'price_yearly'  => $data['price_yearly'],
                'currency'      => $data['currency'] ?? 'NGN',
                'limits'        => $data['limits'] ?? [],
                'is_active'     => $data['is_active'] ?? true,
            ]);

            // Replace all attached features with the new selection
            $plan->features()->sync($featureIds);

            return $plan->fresh();
        });
    }
}