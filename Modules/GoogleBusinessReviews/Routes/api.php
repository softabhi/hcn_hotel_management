<?php

use Illuminate\Support\Facades\Route;
use Modules\GoogleBusinessReviews\Http\Controllers\Api\V1\GoogleBusinessReviewsApiController;

Route::prefix('v1')->group(function (): void {
    Route::get('/google-reviews', [GoogleBusinessReviewsApiController::class, 'googleReviews']);
});
