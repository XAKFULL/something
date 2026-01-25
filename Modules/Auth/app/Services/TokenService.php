<?php

namespace Modules\Auth\Services;

use Carbon\Carbon;
use Laravel\Passport\Passport;
use Modules\Auth\Contracts\HasType;

class TokenService
{
    public function createToken(HasType $user, string $type, int $lifetime): array
    {
        $token = $user->createToken(
            "{$type}_token",
            ['*'],
            now()->addMinutes($lifetime)
        );

        return [
            'access_token' => $token->accessToken,
            'token_type' => 'Bearer',
            'expires_in' => $lifetime * 60,
            'user' => $user
        ];
    }

    public function revokeTokens(HasType $user): void
    {
        $user->tokens()->update(['revoked' => true]);
    }
}
