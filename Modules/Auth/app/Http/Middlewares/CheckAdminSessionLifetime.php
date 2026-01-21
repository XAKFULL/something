<?php

namespace Modules\Auth\Http\Middleware;

class CheckAdminSessionLifetime
{
    public function handle($request, \Closure $next)
    {
        if (auth()->guard('admin')->check()) {
            $expiresAt = session('admin_expires_at', now()->addMinutes(30));

            if (now()->greaterThan($expiresAt)) {
                auth()->guard('admin')->logout();
                session()->invalidate();
                return redirect()->route('admin.login');
            }

            session()->put('admin_expires_at', now()->addMinutes(30));
        }

        return $next($request);
    }
}
