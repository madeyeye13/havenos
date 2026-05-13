<?php

// routes/web.php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HavenOS — Route file
|
| Status key:
|   ✅ = real Livewire component wired up
|   ⏳ = TODO closure, replaced when module is built
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'))->name('home');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| PLATFORM AUTH
|--------------------------------------------------------------------------
*/
Route::middleware(['web'])
    ->prefix('platform')
    ->name('platform.auth.')
    ->group(function () {
        Route::get('/login', \App\Livewire\Platform\Auth\Login::class)->name('login'); // ✅
    });

/*
|--------------------------------------------------------------------------
| PLATFORM
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth', 'platform.access'])
    ->prefix('platform')
    ->name('platform.')
    ->group(function () {

        Route::get('/dashboard', \App\Livewire\Platform\Dashboard::class)->name('dashboard'); // ✅

        // Church management ✅
        Route::prefix('tenants')->name('tenants.')->group(function () {
            Route::get('/',              \App\Livewire\Platform\Tenants\TenantList::class)->name('index');
            Route::get('/create',        \App\Livewire\Platform\Tenants\CreateTenant::class)->name('create');
            Route::get('/{tenant}',      \App\Livewire\Platform\Tenants\ShowTenant::class)->name('show');
            Route::get('/{tenant}/edit', \App\Livewire\Platform\Tenants\EditTenant::class)->name('edit');
        });

        // Plan management ✅
        Route::prefix('plans')->name('plans.')->group(function () {
            Route::get('/',            \App\Livewire\Platform\Plans\PlanList::class)->name('index');
            Route::get('/create',      \App\Livewire\Platform\Plans\CreatePlan::class)->name('create');
            Route::get('/{plan}',      \App\Livewire\Platform\Plans\ShowPlan::class)->name('show');
            Route::get('/{plan}/edit', \App\Livewire\Platform\Plans\EditPlan::class)->name('edit');
        });

        // Billing & subscriptions ✅
        Route::prefix('billing')->name('billing.')->group(function () {
            Route::get('/',                              \App\Livewire\Platform\Billing\BillingOverview::class)->name('index');
            Route::get('/subscriptions',                 \App\Livewire\Platform\Billing\SubscriptionList::class)->name('subscriptions');
            Route::get('/subscriptions/{subscription}',  \App\Livewire\Platform\Billing\ShowSubscription::class)->name('subscriptions.show');
        });

        // Domains ⏳
        Route::prefix('domains')->name('domains.')->group(function () {
            Route::get('/', fn() => 'TODO: Domain List')->name('index');
        });

        // Themes ⏳
        Route::prefix('themes')->name('themes.')->group(function () {
            Route::get('/',                   fn() => 'TODO: Theme List')->name('index');
            Route::get('/palettes/create',    fn() => 'TODO: Create Palette')->name('palettes.create');
            Route::get('/palettes/{palette}', fn() => 'TODO: Edit Palette')->name('palettes.edit');
            Route::get('/fonts/create',       fn() => 'TODO: Create Font')->name('fonts.create');
        });

        Route::get('/analytics', fn() => 'TODO: Analytics')->name('analytics');
        Route::get('/health',    fn() => 'TODO: Health Dashboard')->name('health');

        Route::prefix('support')->name('support.')->group(function () {
            Route::get('/', fn() => 'TODO: Support Dashboard')->name('index');
        });
    });

/*
|--------------------------------------------------------------------------
| TENANT — Church operational layer
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'resolve.tenant', 'tenant.theme'])
    ->name('tenant.')
    ->group(function () {

        // ── Auth ✅ ────────────────────────────────────────────────────────
        Route::get('/login',                  \App\Livewire\Tenant\Auth\Login::class)->name('auth.login');
        Route::get('/forgot-password',        \App\Livewire\Tenant\Auth\ForgotPassword::class)->name('auth.forgot');
        Route::get('/reset-password/{token}', \App\Livewire\Tenant\Auth\ResetPassword::class)->name('auth.reset');
        Route::get('/invitation/{token}',     \App\Livewire\Tenant\Auth\AcceptInvitation::class)->name('auth.invitation');

        // ── Onboarding ✅ (auth required, no subscription check) ──────────
        Route::middleware('auth')
            ->prefix('onboarding')
            ->name('onboarding.')
            ->group(function () {
                Route::get('/subscription', \App\Livewire\Tenant\Onboarding\SelectSubscription::class)->name('subscription');
                Route::get('/setup',        \App\Livewire\Tenant\Onboarding\SetupWizard::class)->name('setup');
            });

        // ── Subscription expired holding page ─────────────────────────────
        Route::middleware('auth')
            ->get('/subscription/expired', fn() => 'TODO: Subscription Expired')
            ->name('subscription.expired');

        // ── Operational routes (auth + subscription + onboarding done) ────
        Route::middleware(['auth', 'subscription.valid'])->group(function () {

            Route::get('/dashboard', fn() => 'TODO: Dashboard')->name('dashboard');

            Route::prefix('branches')->name('branches.')->group(function () {
                Route::get('/',              fn() => 'TODO: Branch List')->name('index');
                Route::get('/create',        fn() => 'TODO: Create Branch')->name('create');
                Route::get('/{branch}',      fn() => 'TODO: Show Branch')->name('show');
                Route::get('/{branch}/edit', fn() => 'TODO: Edit Branch')->name('edit');
            });

            Route::prefix('departments')->name('departments.')->group(function () {
                Route::get('/',                  fn() => 'TODO: Department List')->name('index');
                Route::get('/create',            fn() => 'TODO: Create Department')->name('create');
                Route::get('/{department}',      fn() => 'TODO: Show Department')->name('show');
                Route::get('/{department}/edit', fn() => 'TODO: Edit Department')->name('edit');
            });

            Route::prefix('members')->name('members.')->group(function () {
                Route::get('/',              fn() => 'TODO: Member List')->name('index');
                Route::get('/create',        fn() => 'TODO: Create Member')->name('create');
                Route::get('/import',        fn() => 'TODO: Import Members')->name('import');
                Route::get('/{member}',      fn() => 'TODO: Member Profile')->name('show');
                Route::get('/{member}/edit', fn() => 'TODO: Edit Member')->name('edit');
            });

            Route::prefix('visitors')->name('visitors.')->group(function () {
                Route::get('/',          fn() => 'TODO: Visitor List')->name('index');
                Route::get('/create',    fn() => 'TODO: Register Visitor')->name('create');
                Route::get('/{visitor}', fn() => 'TODO: Show Visitor')->name('show');
            });

            Route::prefix('followup')->name('followup.')->group(function () {
                Route::get('/',           fn() => 'TODO: Follow-up List')->name('index');
                Route::get('/{followUp}', fn() => 'TODO: Show Follow-up')->name('show');
            });

            Route::prefix('attendance')->name('attendance.')->group(function () {
                Route::get('/',        fn() => 'TODO: Attendance Overview')->name('index');
                Route::get('/record',  fn() => 'TODO: Record Attendance')->name('record');
                Route::get('/reports', fn() => 'TODO: Attendance Reports')->name('reports');
            });

            Route::prefix('finance')->name('finance.')->group(function () {
                Route::get('/',          fn() => 'TODO: Finance Dashboard')->name('index');
                Route::get('/tithes',    fn() => 'TODO: Tithe Records')->name('tithes');
                Route::get('/offerings', fn() => 'TODO: Offering Records')->name('offerings');
                Route::get('/expenses',  fn() => 'TODO: Expense Records')->name('expenses');
                Route::get('/reports',   fn() => 'TODO: Finance Reports')->name('reports');
            });

            Route::prefix('communication')->name('communication.')->group(function () {
                Route::get('/',      fn() => 'TODO: Communication Hub')->name('index');
                Route::get('/sms',   fn() => 'TODO: SMS Broadcast')->name('sms');
                Route::get('/email', fn() => 'TODO: Email Broadcast')->name('email');
            });

            Route::prefix('events')->name('events.')->group(function () {
                Route::get('/',             fn() => 'TODO: Event List')->name('index');
                Route::get('/create',       fn() => 'TODO: Create Event')->name('create');
                Route::get('/{event}',      fn() => 'TODO: Show Event')->name('show');
                Route::get('/{event}/edit', fn() => 'TODO: Edit Event')->name('edit');
            });

            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('/',        fn() => 'TODO: Reports Dashboard')->name('index');
                Route::get('/growth',  fn() => 'TODO: Growth Report')->name('growth');
                Route::get('/finance', fn() => 'TODO: Finance Summary')->name('finance');
            });

            Route::prefix('settings')->name('settings.')->group(function () {
                Route::get('/',             fn() => 'TODO: General Settings')->name('general');
                Route::get('/branding',     fn() => 'TODO: Branding Settings')->name('branding');
                Route::get('/domains',      fn() => 'TODO: Domain Settings')->name('domains');
                Route::get('/users',        fn() => 'TODO: User Management')->name('users');
                Route::get('/roles',        fn() => 'TODO: Roles & Permissions')->name('roles');
                Route::get('/subscription', fn() => 'TODO: Subscription Settings')->name('subscription');
                Route::get('/theme',        fn() => 'TODO: Theme Settings')->name('theme');
            });
        });
    });