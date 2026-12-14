<?php

namespace Modules\IndianPaymentGateways\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\IndianPaymentGateways\Livewire\Admin\PaymentGatewaysConsole;
use Modules\IndianPaymentGateways\Services\IndianPaymentGatewayService;

class IndianPaymentGatewaysServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IndianPaymentGatewayService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'indian-payments');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Livewire::component('indian-payments.admin.console', PaymentGatewaysConsole::class);

        if (! $this->app->routesAreCached()) {
            Route::middleware('web')->group(__DIR__.'/../Routes/web.php');
            Route::prefix('api')->middleware('api')->group(__DIR__.'/../Routes/api.php');
        }
    }
}
