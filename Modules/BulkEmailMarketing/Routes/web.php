<?php

use Illuminate\Support\Facades\Route;
use Modules\BulkEmailMarketing\Livewire\Admin\BulkEmailMarketingManager;

Route::middleware(['auth', 'property.scope'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/bulk-email', BulkEmailMarketingManager::class)->name('bulk-email');
    Route::get('/bulk-email/sample-csv', function () {
        $user = auth()->user();
        abort_unless($user && ($user->isAdminOnly() || $user->hasPermission('marketing.bulk_email') || $user->hasPermission('seo.manage')), 403);

        $csv = "email,name,city,coupon_code\n"
            ."aarav.sen@example.com,Aarav Sen,Kolkata,FESTIVE15\n"
            ."priya.chatterjee@example.com,Priya Chatterjee,Delhi,FESTIVE15\n"
            ."rohit.banerjee@example.com,Rohit Banerjee,Mumbai,WELCOME10\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="hcn-bulk-email-contacts-sample.csv"',
        ]);
    })->name('bulk-email.sample-csv');
});
