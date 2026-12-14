<?php

use Illuminate\Support\Facades\Route;
use Modules\SmsAndWhatsapp\Livewire\Admin\SmsAndWhatsappConsole;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'property.scope'])
    ->group(function (): void {
        Route::get('/sms-whatsapp', SmsAndWhatsappConsole::class)->name('sms-whatsapp');
    });
