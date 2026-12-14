<?php

use Illuminate\Support\Facades\Route;
use Modules\SmsAndWhatsapp\Http\Controllers\SmsAndWhatsappApiController;

Route::prefix('v1/messaging')->group(function (): void {
    Route::get('/status', [SmsAndWhatsappApiController::class, 'status']);
});
