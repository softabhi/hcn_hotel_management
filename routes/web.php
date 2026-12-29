<?php

use App\Http\Controllers\Auth\GoogleAndVerificationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\SeoController;
use App\Livewire\Admin\AuditLogViewer;
use App\Livewire\Admin\BookingDesk;
use App\Livewire\Admin\BookingShow;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\FinanceCentre;
use App\Livewire\Admin\GuestCrmManager;
use App\Livewire\Admin\InventoryManager;
use App\Livewire\Admin\NotificationAndSettingsCentre;
use App\Livewire\Admin\OperationsBoard;
use App\Livewire\Admin\ProfileSecurity;
use App\Livewire\Admin\PropertiesManager;
use App\Livewire\Admin\RatesAndPoliciesManager;
use App\Livewire\Admin\ReportsAndIntelligence;
use App\Livewire\Admin\ReservationCalendar;
use App\Livewire\Admin\SeoManager;
use App\Livewire\Admin\StaffAccessManager;
use App\Livewire\Admin\SystemModulesManager;
use App\Livewire\Admin\ThemeCustomizer;
use App\Livewire\Admin\WebsiteCmsManager;
use App\Livewire\Auth\ForgotPasswordPage;
use App\Livewire\Auth\GuestLoginPage;
use App\Livewire\Auth\GuestRegisterPage;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\VerifyEmailPage;
use App\Livewire\PublicSite\AboutPage;
use App\Livewire\PublicSite\BookingConfirmation;
use App\Livewire\PublicSite\BookingFunnel;
use App\Livewire\PublicSite\ContactPage;
use App\Livewire\PublicSite\FaqPage;
use App\Livewire\PublicSite\GuestPortalPage;
use App\Livewire\PublicSite\HomePage;
use App\Livewire\PublicSite\OffersPage;
use App\Livewire\PublicSite\PolicyPage;
use App\Livewire\PublicSite\PropertyDiscovery;
use App\Livewire\PublicSite\PropertyMicrosite;
use App\Livewire\PublicSite\RoomDetailPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes (Editorial Booking Experience)
|--------------------------------------------------------------------------
*/
Route::get('/', HomePage::class)->name('home');
Route::get('/properties', PropertyDiscovery::class)->name('properties.index');
Route::get('/properties/{slug}', PropertyMicrosite::class)->name('properties.show');
Route::get('/properties/{propertySlug}/rooms/{roomTypeSlug}', RoomDetailPage::class)->name('rooms.show');
Route::get('/book', BookingFunnel::class)->name('book');
Route::get('/booking-confirmation/{publicToken}', BookingConfirmation::class)->name('booking.confirmation');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/offers', OffersPage::class)->name('offers');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/faq', FaqPage::class)->name('faq');
Route::get('/policies/{type}', PolicyPage::class)->name('policies.show');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/documents/invoices/{publicToken}', [DocumentController::class, 'showInvoice'])->name('documents.invoice');

/*
|--------------------------------------------------------------------------
| Customer & Staff Authentication + Verification + Google OAuth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', LoginPage::class)->name('login');
    Route::get('/guest/login', GuestLoginPage::class)->name('guest.login');
    Route::get('/register', GuestRegisterPage::class)->name('register');
    Route::get('/forgot-password', ForgotPasswordPage::class)->name('password.request');
});

Route::get('/verify-email', VerifyEmailPage::class)->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [GoogleAndVerificationController::class, 'verifyEmailLink'])
    ->middleware('signed')
    ->name('verification.verify.link');

Route::get('/auth/google/redirect', [GoogleAndVerificationController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAndVerificationController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/auth/google/sandbox', [GoogleAndVerificationController::class, 'handleGoogleSandbox'])->name('auth.google.sandbox');

Route::get('/account', GuestPortalPage::class)->middleware('auth')->name('guest.portal');

Route::post('/logout', function (Request $request) {
    $wasGuest = $request->user()?->isGuestAccount() ?? false;
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route($wasGuest ? 'guest.login' : 'login');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Multi-Property Admin & Operations Control Centre
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'property.scope'])
    ->group(function () {
        Route::get('/', Dashboard::class)->name('dashboard');
        Route::get('/properties', PropertiesManager::class)->name('properties');
        Route::get('/staff', StaffAccessManager::class)->name('staff');
        Route::get('/inventory', InventoryManager::class)->name('inventory');
        Route::get('/calendar', ReservationCalendar::class)->name('calendar');
        Route::get('/bookings', BookingDesk::class)->name('bookings');
        Route::get('/bookings/{booking}', BookingShow::class)->name('bookings.show');
        Route::get('/bookings/{booking}/print-thermal', [DocumentController::class, 'showThermalBookingBill'])
            ->name('bookings.print-thermal');
        Route::get('/rates', RatesAndPoliciesManager::class)->name('rates');
        Route::get('/guests', GuestCrmManager::class)->name('guests');
        Route::get('/finance', FinanceCentre::class)->name('finance');
        Route::get('/operations', OperationsBoard::class)->name('operations');
        Route::get('/notifications', NotificationAndSettingsCentre::class)->name('notifications');
        Route::get('/website-cms', WebsiteCmsManager::class)->name('cms');
        Route::get('/theme', ThemeCustomizer::class)->name('theme');
        Route::get('/seo', SeoManager::class)->name('seo');
        Route::get('/reports', ReportsAndIntelligence::class)->name('reports');
        Route::get('/modules', SystemModulesManager::class)->name('modules');
        Route::get('/modules/{moduleKey}/download-package', [DocumentController::class, 'downloadModulePackage'])
            ->name('modules.download-package');
        Route::get('/audit-logs', AuditLogViewer::class)->name('audit');
        Route::get('/profile', ProfileSecurity::class)->name('profile');

        Route::get('/guest-documents/{guestDocument}', [DocumentController::class, 'downloadGuestDocument'])
            ->name('guest-documents.download');
        Route::get('/properties/{property}/inventory-export', [DocumentController::class, 'exportInventoryCsv'])
            ->name('inventory.export');
    });

/*
|--------------------------------------------------------------------------
| System Deployment & Maintenance Utility Routes
|--------------------------------------------------------------------------
*/
Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Application cache, config, route, view, and compiled files cleared.',
        'output' => trim(Artisan::output()),
    ]);
})->name('system.clear-cache');

Route::get('/migrate', function () {
    Artisan::call('migrate', ['--force' => true]);

    return response()->json([
        'status' => 'success',
        'message' => 'Database migrations executed successfully.',
        'output' => trim(Artisan::output()),
    ]);
})->name('system.migrate');

Route::get('/seed/{class?}', function (Request $request, ?string $class = null) {
    $rawClass = trim((string) ($class ?: $request->query('class', '')));
    $params = ['--force' => true];

    if ($rawClass !== '') {
        $normalized = str_replace('/', '\\', $rawClass);
        if (! str_contains($normalized, '\\') && class_exists("Database\\Seeders\\{$normalized}")) {
            $normalized = "Database\\Seeders\\{$normalized}";
        }
        $params['--class'] = $normalized;
    }

    Artisan::call('db:seed', $params);

    return response()->json([
        'status' => 'success',
        'seeder' => $params['--class'] ?? 'Database\\Seeders\\DatabaseSeeder',
        'output' => trim(Artisan::output()),
    ]);
})->where('class', '.*')->name('system.seed');

Route::get('/storage-link', function () {
    Artisan::call('storage:link');

    return response()->json([
        'status' => 'success',
        'message' => 'Storage symbolic link processed.',
        'output' => trim(Artisan::output()),
    ]);
})->name('system.storage-link');


use Illuminate\Support\Facades\Mail;
Route::get('/test-mail', function () {

    Mail::raw('this is abhishek SMTP is working successfully!', function ($message) {
        $message->to('kdhar499@gmail.com')
                ->subject('Laravel SMTP Test');
    });

    return 'Helo abhishek - Email sent successfully!';
});