<?php

use Illuminate\Support\Facades\Route;
use Modules\DiningAndActivities\Http\Controllers\Api\V1\DiningAndActivitiesApiController;

Route::prefix('v1')->group(function (): void {
    Route::prefix('experiences')->group(function (): void {
        Route::get('/catalog', [DiningAndActivitiesApiController::class, 'catalog']);
        Route::get('/food-orders', [DiningAndActivitiesApiController::class, 'runningOrders']);
        Route::post('/food-orders', [DiningAndActivitiesApiController::class, 'placeFoodOrder']);
        Route::post('/food-orders/{orderNumber}/append-items', [DiningAndActivitiesApiController::class, 'appendFoodOrderItems']);
        Route::post('/table-bookings', [DiningAndActivitiesApiController::class, 'createTableBooking']);
        Route::post('/activity-bookings', [DiningAndActivitiesApiController::class, 'bookActivityPass']);
    });

    Route::prefix('guest')->middleware('auth.customer')->group(function (): void {
        Route::get('/experiences', [DiningAndActivitiesApiController::class, 'guestExperiences']);
    });
});
