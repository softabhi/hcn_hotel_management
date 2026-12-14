<?php

namespace Modules\DiningAndActivities\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\DiningAndActivities\Livewire\Admin\DiningAndActivitiesConsole;
use Modules\DiningAndActivities\Livewire\Admin\KitchenKotDisplay;
use Modules\DiningAndActivities\Livewire\Admin\StewardOrderPos;
use Modules\DiningAndActivities\Livewire\PublicSite\DiningAndActivitiesPage;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;

class DiningAndActivitiesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DiningAndActivitiesService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'dining-activities');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Livewire::component('dining-activities.admin.console', DiningAndActivitiesConsole::class);
        Livewire::component('dining-activities.admin.kitchen-kot', KitchenKotDisplay::class);
        Livewire::component('dining-activities.admin.steward-pos', StewardOrderPos::class);
        Livewire::component('dining-activities.public.page', DiningAndActivitiesPage::class);

        if (! $this->app->routesAreCached()) {
            Route::middleware('web')->group(__DIR__.'/../Routes/web.php');
            Route::prefix('api')->middleware('api')->group(__DIR__.'/../Routes/api.php');
        }
    }
}
