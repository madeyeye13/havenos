<?php

// app/Data/TenantData.php
namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Unique;

class TenantData extends Data
{
    public function __construct(
        #[Required]
        public readonly string $name,

        #[Required, Unique('tenants', 'slug')]
        public readonly string $slug,

        #[Required]
        public readonly string $email,

        public readonly string $country = 'NG',
        public readonly string $currency = 'NGN',
        public readonly string $timezone = 'Africa/Lagos',
    ) {}
}