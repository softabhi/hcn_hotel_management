<?php

namespace Modules\GoogleBusinessReviews\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\GoogleBusinessReviews\Services\GoogleBusinessReviewService;

class GoogleBusinessReviewsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(GoogleBusinessReviewService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'google-reviews');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        if (! $this->app->routesAreCached()) {
            Route::prefix('api')->middleware('api')->group(__DIR__.'/../Routes/api.php');
        }
    }
}
