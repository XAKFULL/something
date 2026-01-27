<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AdminAuthController;
use Modules\Auth\Http\Controllers\UserAuthController;

Route::prefix('auth')->group(function () {

    // Пользовательские маршруты
    Route::prefix('users')->name('users')->group(function () {

        Route::post('login', [UserAuthController::class, 'login'])->name('.login');

        Route::middleware('auth:user')->group(function () {
            Route::post('logout', [UserAuthController::class, 'logout'])->name('.logout');
            Route::get('', [UserAuthController::class, 'me']);
        });
    });

    // Админские маршруты
    Route::prefix('admins')->name('admins.')->group(function () {

        Route::prefix('login')->name('login')->group(function () {
            Route::post('', [AdminAuthController::class, 'login']);
            Route::post('send', [AdminAuthController::class, 'sendLoginLink'])->name('.send');
            Route::get('verify', [AdminAuthController::class, 'verifyLoginLink'])->name('.verify');
        });

        Route::prefix('password')->name('password.')->group(function () {
            Route::post('send', [AdminAuthController::class, 'sendResetPasswordLink'])->name('send');
            Route::get('verify', [AdminAuthController::class, 'verifyResetPasswordLink'])->name('verify');
        });

        Route::middleware('auth:admin')->group(function () {
            Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
            Route::get('', [AdminAuthController::class, 'me']);
        });
    });
});
