<?php

use Illuminate\Support\Facades\Route;
use Modules\DiningAndActivities\Http\Controllers\DiningThermalPrintController;
use Modules\DiningAndActivities\Livewire\Admin\DiningAndActivitiesConsole;
use Modules\DiningAndActivities\Livewire\Admin\KitchenKotDisplay;
use Modules\DiningAndActivities\Livewire\Admin\StewardOrderPos;
use Modules\DiningAndActivities\Livewire\PublicSite\DiningAndActivitiesPage;

Route::get('/experiences', DiningAndActivitiesPage::class)->name('experiences');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'property.scope'])
    ->group(function (): void {
        Route::get('/dining-activities', DiningAndActivitiesConsole::class)->name('dining-activities');
        Route::get('/kitchen-kot', KitchenKotDisplay::class)->name('kitchen-kot');
        Route::get('/steward-pos', StewardOrderPos::class)->name('steward-pos');
        Route::get('/dining-activities/kots/{kot}/print', [DiningThermalPrintController::class, 'printKot'])
            ->name('dining-activities.kot.print');
        Route::get('/dining-activities/orders/{order}/print-bill', [DiningThermalPrintController::class, 'printOrderBill'])
            ->name('dining-activities.order.print-bill');
    });
