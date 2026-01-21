<?php

namespace Modules\Auth\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class PassportServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Указываем, что токены для админов используют другую модель
        Passport::tokensCan([
            'admin-access' => 'Full access to admin panel',
            'user-access' => 'Standard user permissions',
        ]);

        // Кастомная логика привязки токенов к моделям
        Passport::useTokenModel(\Modules\Auth\Models\CustomAccessToken::class);
        Passport::useRefreshTokenModel(\Modules\Auth\Models\CustomRefreshToken::class);
    }
}
