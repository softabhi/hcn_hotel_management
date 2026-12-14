<?php

use App\Http\Controllers\Api\V1\AdminApiController;
use App\Http\Controllers\Api\V1\CustomerAuthApiController;
use App\Http\Controllers\Api\V1\GuestPortalApiController;
use App\Http\Controllers\Api\V1\PaymentWebhookController;
use App\Http\Controllers\Api\V1\PublicApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    // Public Discovery, CMS & Booking API (consumed by Web & Flutter App)
    Route::get('/health', [PublicApiController::class, 'health']);
    Route::get('/system/version', [PublicApiController::class, 'systemVersion']);
    Route::get('/bootstrap', [PublicApiController::class, 'bootstrap']);
    Route::get('/theme', [PublicApiController::class, 'theme']);
    Route::get('/properties', [PublicApiController::class, 'properties']);
    Route::get('/properties/{slug}', [PublicApiController::class, 'showProperty']);
    Route::get('/properties/{slug}/rooms/{roomSlug}', [PublicApiController::class, 'showRoomType']);
    Route::get('/properties/{slug}/availability', [PublicApiController::class, 'availability']);
    Route::get('/offers', [PublicApiController::class, 'offers']);
    Route::post('/quotes', [PublicApiController::class, 'quote']);
    Route::post('/contact', [PublicApiController::class, 'submitContact']);
    Route::post('/bookings', [PublicApiController::class, 'createBooking'])->middleware('throttle:public-booking');

    // Customer Auth (Manual Registration + Mandatory Email Verification, Email/Phone Login, Google Sign-In)
    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [CustomerAuthApiController::class, 'register']);
        Route::post('/verify-email', [CustomerAuthApiController::class, 'verifyEmail']);
        Route::post('/resend-verification', [CustomerAuthApiController::class, 'resendVerification']);
        Route::post('/login', [CustomerAuthApiController::class, 'login']);
        Route::post('/google', [CustomerAuthApiController::class, 'google']);
        Route::post('/google/mobile-start', [CustomerAuthApiController::class, 'googleMobileStart']);
        Route::get('/google/mobile-poll/{ticket}', [CustomerAuthApiController::class, 'googleMobilePoll']);
        Route::post('/forgot-password', [CustomerAuthApiController::class, 'forgotPassword']);
        Route::post('/reset-password', [CustomerAuthApiController::class, 'resetPassword']);

        Route::middleware('auth.customer')->group(function (): void {
            Route::get('/me', [CustomerAuthApiController::class, 'me']);
            Route::match(['put', 'post'], '/profile', [CustomerAuthApiController::class, 'updateProfile']);
            Route::put('/password', [CustomerAuthApiController::class, 'updatePassword']);
            Route::post('/logout', [CustomerAuthApiController::class, 'logout']);
        });
    });

    // Verified Authenticated Guest Stays, Bill Payment & GST Tax Invoices
    Route::prefix('guest')->middleware('auth.customer')->group(function (): void {
        Route::get('/bookings', [GuestPortalApiController::class, 'bookings']);
        Route::post('/bookings', [GuestPortalApiController::class, 'createBooking']);
        Route::get('/bookings/{bookingNumber}', [GuestPortalApiController::class, 'showBooking']);
        Route::post('/bookings/{bookingNumber}/cancel', [GuestPortalApiController::class, 'cancelBooking']);
        Route::post('/bookings/{bookingNumber}/checkout-session', [GuestPortalApiController::class, 'checkoutSession']);
        Route::post('/bookings/{bookingNumber}/pay', [GuestPortalApiController::class, 'payBill']);
        Route::get('/invoices', [GuestPortalApiController::class, 'invoices']);
        Route::get('/invoices/{invoiceNumber}', [GuestPortalApiController::class, 'showInvoice']);
        Route::post('/reviews', [GuestPortalApiController::class, 'submitReview']);
    });

    // Verified Server-Side Payment Webhooks (Idempotent)
    Route::post('/webhooks/payments/{provider}', [PaymentWebhookController::class, 'handle']);

    // Property-Scoped Staff & Operations API
    Route::prefix('admin')->middleware(['property.scope'])->group(function (): void {
        Route::get('/properties', [AdminApiController::class, 'properties']);
        Route::get('/properties/{property}/inventory', [AdminApiController::class, 'inventory']);
        Route::get('/bookings', [AdminApiController::class, 'bookings']);
        Route::get('/bookings/{booking}', [AdminApiController::class, 'showBooking']);
        Route::post('/bookings', [AdminApiController::class, 'createBooking']);
        Route::patch('/bookings/{booking}/pricing', [AdminApiController::class, 'updateBookingPricing']);
        Route::post('/bookings/{booking}/check-in', [AdminApiController::class, 'checkIn']);
        Route::post('/bookings/{booking}/check-out', [AdminApiController::class, 'checkOut']);
        Route::get('/invoices', [AdminApiController::class, 'invoices']);
        Route::get('/reports/kpis', [AdminApiController::class, 'kpis']);
    });
});
