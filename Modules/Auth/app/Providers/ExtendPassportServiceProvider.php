<?php

namespace Modules\Auth\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class ExtendPassportServiceProvider extends ServiceProvider
{
    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        Passport::tokensExpireIn(now()->addMinutes(
            config('auth.sessions.user.lifetime')
        ));

        Passport::refreshTokensExpireIn(now()->addDays(30));
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        Passport::ignoreRoutes();
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
