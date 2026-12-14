<?php

namespace Modules\SmsAndWhatsapp\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\SmsAndWhatsapp\Livewire\Admin\SmsAndWhatsappConsole;
use Modules\SmsAndWhatsapp\Services\SmsAndWhatsappService;

class SmsAndWhatsappServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SmsAndWhatsappService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'sms-whatsapp');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Livewire::component('sms-whatsapp.admin.console', SmsAndWhatsappConsole::class);

        if (! $this->app->routesAreCached()) {
            Route::middleware('web')->group(__DIR__.'/../Routes/web.php');
            Route::prefix('api')->middleware('api')->group(__DIR__.'/../Routes/api.php');
        }
    }
}
