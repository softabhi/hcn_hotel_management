<?php

use Illuminate\Support\Facades\Route;
use Modules\SeoAndBlog\Http\Controllers\Api\V1\SeoAndBlogApiController;

Route::prefix('v1/blog')->group(function () {
    Route::get('/posts', [SeoAndBlogApiController::class, 'index']);
    Route::get('/posts/{slug}', [SeoAndBlogApiController::class, 'show']);
    Route::post('/posts/{slug}/comments', [SeoAndBlogApiController::class, 'submitComment']);
    Route::post('/posts/{slug}/like', [SeoAndBlogApiController::class, 'like']);
});
