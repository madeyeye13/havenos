<?php

// app/Providers/EventServiceProvider.php
namespace App\Providers;

use App\Events\Platform\TenantCreated;
use App\Listeners\Platform\HandleTenantCreated;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TenantCreated::class => [
            HandleTenantCreated::class,
        ],
    ];

    // Auto-discovers events in app/Events — useful as the project grows
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}