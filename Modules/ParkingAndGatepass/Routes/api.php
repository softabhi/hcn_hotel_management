<?php

use Illuminate\Support\Facades\Route;
use Modules\ParkingAndGatepass\Http\Controllers\ParkingAndGatepassApiController;

Route::prefix('v1/parking-gatepass')->group(function (): void {
    Route::get('/overview', [ParkingAndGatepassApiController::class, 'overview']);
    Route::post('/request-pass', [ParkingAndGatepassApiController::class, 'requestPass']);
});
