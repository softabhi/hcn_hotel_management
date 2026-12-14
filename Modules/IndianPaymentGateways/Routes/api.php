<?php

use Illuminate\Support\Facades\Route;
use Modules\IndianPaymentGateways\Http\Controllers\IndianPaymentsApiController;

Route::prefix('v1/payments')->group(function (): void {
    Route::get('/methods', [IndianPaymentsApiController::class, 'methods']);
    Route::post('/initiate', [IndianPaymentsApiController::class, 'initiate']);
    Route::post('/verify', [IndianPaymentsApiController::class, 'verify']);
});
