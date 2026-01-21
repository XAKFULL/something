<?php

namespace Modules\Auth\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;

class CheckOAuthUserType
{
    public function handle($request, Closure $next, $guard = null)
    {
        $auth = auth($guard);

        if (!$auth->check()) {
            throw new AuthenticationException('Unauthenticated');
        }

        $expectedType = $guard === 'admin-api' ? 'admin' : 'user';

        if ($auth->user()->getTable() !== ($expectedType === 'admin' ? 'administrators' : 'users')) {
            throw new AuthenticationException('Invalid token type');
        }

        return $next($request);
    }
}
