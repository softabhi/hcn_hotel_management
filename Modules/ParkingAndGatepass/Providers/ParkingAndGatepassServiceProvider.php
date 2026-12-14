<?php

namespace Modules\ParkingAndGatepass\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\ParkingAndGatepass\Livewire\Admin\GuardSecurityDesk;
use Modules\ParkingAndGatepass\Livewire\Admin\ParkingAndGatepassConsole;
use Modules\ParkingAndGatepass\Services\ParkingAndGatepassService;

class ParkingAndGatepassServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ParkingAndGatepassService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'parking-gatepass');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Livewire::component('parking-gatepass.admin.console', ParkingAndGatepassConsole::class);
        Livewire::component('parking-gatepass.admin.guard-desk', GuardSecurityDesk::class);

        if (! $this->app->routesAreCached()) {
            Route::middleware('web')->group(__DIR__.'/../Routes/web.php');
            Route::prefix('api')->middleware('api')->group(__DIR__.'/../Routes/api.php');
        }
    }
}
