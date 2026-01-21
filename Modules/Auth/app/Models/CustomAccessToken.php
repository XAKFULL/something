<?php

namespace Modules\Auth\Models;

use Laravel\Passport\Token as PassportToken;

class CustomAccessToken extends PassportToken
{
    protected $casts = [
        'scopes' => 'array',
        'user_type' => 'string', // admin или user
    ];

    // Автоматически определяем тип при создании
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($token) {
            $token->user_type = match($token->user->getTable()) {
                'users' => 'user',
                'administrators' => 'admin',
                default => throw new \Exception('Invalid user type')
            };
        });
    }
}

// Аналогично для CustomRefreshToken
