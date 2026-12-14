<?php

use Illuminate\Support\Facades\Route;
use Modules\HrmsAndPayroll\Http\Controllers\HrmsAndPayrollApiController;
use Modules\HrmsAndPayroll\Livewire\Admin\HrmsAndPayrollConsole;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'property.scope'])
    ->group(function (): void {
        Route::get('/hrms', HrmsAndPayrollConsole::class)->name('hrms');
        Route::get('/hrms/payslips/{payroll}', [HrmsAndPayrollApiController::class, 'printPayslip'])
            ->name('hrms.payslip');
    });
