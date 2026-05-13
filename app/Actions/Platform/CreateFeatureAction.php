<?php

// app/Actions/Platform/CreateFeatureAction.php

namespace App\Actions\Platform;

use App\Models\Platform\Feature;

final class CreateFeatureAction
{
    public function execute(string $key, string $name, ?string $description = null): Feature
    {
        return Feature::create([
            'key'         => $key,
            'name'        => $name,
            'description' => $description,
        ]);
    }
}