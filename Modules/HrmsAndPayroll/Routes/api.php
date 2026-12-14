<?php

use Illuminate\Support\Facades\Route;
use Modules\HrmsAndPayroll\Http\Controllers\HrmsAndPayrollApiController;

Route::prefix('v1/hrms')->group(function (): void {
    Route::get('/summary', [HrmsAndPayrollApiController::class, 'summary']);
});
