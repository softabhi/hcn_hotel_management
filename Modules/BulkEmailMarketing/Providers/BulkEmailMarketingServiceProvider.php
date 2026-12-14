<?php

namespace Modules\BulkEmailMarketing\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\BulkEmailMarketing\Livewire\Admin\BulkEmailMarketingManager;
use Modules\BulkEmailMarketing\Services\BulkEmailMarketingService;

class BulkEmailMarketingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(BulkEmailMarketingService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'bulk-email');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Livewire::component('bulk-email.admin.manager', BulkEmailMarketingManager::class);

        if (! $this->app->routesAreCached()) {
            Route::middleware('web')->group(__DIR__.'/../Routes/web.php');
        }
    }
}
