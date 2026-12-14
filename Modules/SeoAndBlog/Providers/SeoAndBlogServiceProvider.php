<?php

namespace Modules\SeoAndBlog\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\SeoAndBlog\Livewire\Admin\SeoAndMarketingDashboard;
use Modules\SeoAndBlog\Livewire\PublicSite\BlogIndexPage;
use Modules\SeoAndBlog\Livewire\PublicSite\BlogShowPage;
use Modules\SeoAndBlog\Services\SeoAndBlogService;

class SeoAndBlogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SeoAndBlogService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'seo-blog');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Livewire::component('seo-blog.admin.dashboard', SeoAndMarketingDashboard::class);
        Livewire::component('seo-blog.public.index', BlogIndexPage::class);
        Livewire::component('seo-blog.public.show', BlogShowPage::class);

        if (! $this->app->routesAreCached()) {
            Route::middleware('web')->group(__DIR__.'/../Routes/web.php');
            Route::prefix('api')->middleware('api')->group(__DIR__.'/../Routes/api.php');
        }
    }
}
