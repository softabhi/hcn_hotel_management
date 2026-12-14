<?php

namespace Modules\HrmsAndPayroll\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\HrmsAndPayroll\Livewire\Admin\HrmsAndPayrollConsole;
use Modules\HrmsAndPayroll\Services\HrmsAndPayrollService;

class HrmsAndPayrollServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(HrmsAndPayrollService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'hrms-payroll');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Livewire::component('hrms-payroll.admin.console', HrmsAndPayrollConsole::class);

        if (! $this->app->routesAreCached()) {
            Route::middleware('web')->group(__DIR__.'/../Routes/web.php');
            Route::prefix('api')->middleware('api')->group(__DIR__.'/../Routes/api.php');
        }
    }
}
