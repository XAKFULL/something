<?php

namespace Modules\Auth\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Laravel\Passport\Passport;

class ExtendPassportServiceProvider extends ServiceProvider
{
    /**
     * Boot the application events.
     */
    public function boot(): void
    {
//        $this->registerPolicies();

        Passport::tokensExpireIn(now()->addMinutes(
            config('auth-module.sessions.user.lifetime')
        ));

        Passport::refreshTokensExpireIn(now()->addDays(30));

        // Регистрация OAuth-клиентов для админов TODO проверь почему нет методов
//        Passport::personalAccessClient(
//            User::class,
//            config('passport.personal_access_client.id'),
//            config('passport.personal_access_client.secret')
//        );
//
//        Passport::personalAccessClient(
//            Admin::class,
//            config('passport.admin_personal_access_client.id'),
//            config('passport.admin_personal_access_client.secret')
//        );
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
    }



    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
