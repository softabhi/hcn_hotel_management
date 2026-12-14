<?php

use Illuminate\Support\Facades\Route;
use Modules\ParkingAndGatepass\Http\Controllers\ParkingAndGatepassApiController;
use Modules\ParkingAndGatepass\Livewire\Admin\GuardSecurityDesk;
use Modules\ParkingAndGatepass\Livewire\Admin\ParkingAndGatepassConsole;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'property.scope'])
    ->group(function (): void {
        Route::get('/guard-desk', GuardSecurityDesk::class)->name('guard-desk');
        Route::get('/parking-gatepass', ParkingAndGatepassConsole::class)->name('parking-gatepass');
        Route::get('/parking-gatepass/print/{gatepass}', [ParkingAndGatepassApiController::class, 'printGatepass'])
            ->name('parking-gatepass.print');
    });
