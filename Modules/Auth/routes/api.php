<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\UserAuthController;
use Laravel\Passport\Http\Controllers\AccessTokenController;

Route::middleware(['auth:passport'])->prefix('v1')->group(function () {
    Route::post('login', [UserAuthController::class, 'login']);
    Route::post('logout', [UserAuthController::class, 'logout'])->name('logout');
});

Route::post('oauth/token', [AccessTokenController::class, 'issueToken'])
    ->middleware('throttle')
    ->name('frontend.oauth.token');

Route::middleware('auth:frontend-api')->group(function () {
    Route::get('user', fn() => auth('frontend-api')->user());
});
