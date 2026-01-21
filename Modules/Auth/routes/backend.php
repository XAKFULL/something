<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AdminAuthController;
use Laravel\Passport\Http\Controllers\AccessTokenController;

Route::middleware(['auth:passport'])->group(function () {
    Route::resource('auths', AdminAuthController::class)->names('auth');
});

Route::post('admin/oauth/token', [AccessTokenController::class, 'issueToken'])
    ->middleware('throttle')
    ->name('admin.oauth.token');

Route::middleware('auth:admin-api')->group(function () {
    Route::get('admin/user', fn() => auth('admin-api')->user());
});

Route::get('reports', 'Admin\ReportController@index')
    ->middleware('scope:admin-access'); // - пример проверки доступа
