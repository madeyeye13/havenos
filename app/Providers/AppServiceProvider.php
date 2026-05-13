<?php

// app/Providers/AppServiceProvider.php
namespace App\Providers;

use App\Policies\Tenant\BranchPolicy;
use App\Policies\Tenant\FinancePolicy;
use App\Policies\Tenant\MemberPolicy;
use App\Models\Tenant\Branch;
use App\Models\Tenant\Member;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // No loadMigrationsFrom needed — all migrations in default folder

        Gate::policy(\App\Models\Tenant\Member::class, \App\Policies\Tenant\MemberPolicy::class);
        Gate::policy(\App\Models\Tenant\Branch::class, \App\Policies\Tenant\BranchPolicy::class);

        Gate::define('finance.view',   [\App\Policies\Tenant\FinancePolicy::class, 'viewAny']);
        Gate::define('finance.record', [\App\Policies\Tenant\FinancePolicy::class, 'record']);
        Gate::define('finance.edit',   [\App\Policies\Tenant\FinancePolicy::class, 'update']);
        Gate::define('finance.delete', [\App\Policies\Tenant\FinancePolicy::class, 'delete']);
        Gate::define('finance.report', [\App\Policies\Tenant\FinancePolicy::class, 'report']);
        Gate::define('finance.export', [\App\Policies\Tenant\FinancePolicy::class, 'export']);
    }
}
