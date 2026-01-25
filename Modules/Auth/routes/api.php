<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AdminAuthController;
use Modules\Auth\Http\Controllers\UserAuthController;

Route::prefix('auth')->group(function () {
    // Пользовательские маршруты
    Route::prefix('users')->group(function () {
        Route::post('login', [UserAuthController::class, 'login']);

        Route::middleware('auth:user')->group(function () {
            Route::post('logout', [UserAuthController::class, 'logout']);
            Route::get('me', [UserAuthController::class, 'me']);
        });
    });

    // Админские маршруты
    Route::prefix('admins')->group(function () {
        Route::post('login', [AdminAuthController::class, 'login']);
        Route::post('forgot-password', [AdminAuthController::class, 'forgotPassword']);
        Route::post('reset-password/{token}', [AdminAuthController::class, 'resetPassword']);

        Route::middleware('auth:admin')->group(function () {
            Route::post('logout', [AdminAuthController::class, 'logout']);
            Route::get('me', [AdminAuthController::class, 'me']);
        });
    });
});
