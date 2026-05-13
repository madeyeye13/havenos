<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\HorizonServiceProvider::class,

    // Registers all tenant middleware aliases — resolve.tenant, subscription.valid,
    // feature, scope.branch, platform.access, tenant.theme
    App\Providers\TenancyServiceProvider::class,

    // Registers event → listener bindings for the platform layer
    App\Providers\EventServiceProvider::class,
];