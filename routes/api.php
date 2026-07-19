<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiActivityController;
use App\Http\Controllers\Api\ApiUserController;
use App\Http\Controllers\Api\ApiReportController;

// Public auth routes
Route::post('/login', [ApiAuthController::class, 'login']);

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);

    // Activities API
    Route::apiResource('activities', ApiActivityController::class)->names('api.activities');

    // Users API (Admin Only inside Controller)
    Route::apiResource('users', ApiUserController::class)->names('api.users');

    // Reports API (Admin Only inside Controller)
    Route::get('/reports', [ApiReportController::class, 'index']);
});
