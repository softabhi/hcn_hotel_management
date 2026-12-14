<?php

use Illuminate\Support\Facades\Route;
use Modules\IndianPaymentGateways\Livewire\Admin\PaymentGatewaysConsole;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'property.scope'])
    ->group(function (): void {
        Route::get('/payment-gateways', PaymentGatewaysConsole::class)->name('payment-gateways');
    });
