<?php

use Illuminate\Support\Facades\Route;
use Modules\SeoAndBlog\Livewire\Admin\SeoAndMarketingDashboard;
use Modules\SeoAndBlog\Livewire\PublicSite\BlogIndexPage;
use Modules\SeoAndBlog\Livewire\PublicSite\BlogShowPage;

Route::get('/journal', BlogIndexPage::class)->name('blog.index');
Route::get('/journal/{slug}', BlogShowPage::class)->name('blog.show');

Route::middleware(['auth', 'property.scope'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/seo-marketing', SeoAndMarketingDashboard::class)->name('seo-marketing');
});
