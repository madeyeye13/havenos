<?php

// app/Actions/Platform/UpdateFeatureAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Feature;

final class UpdateFeatureAction
{
    public function execute(Feature $feature, string $name, ?string $description = null): Feature
    {
        $feature->update([
            'name'        => $name,
            'description' => $description,
        ]);

        return $feature->fresh();
    }
}