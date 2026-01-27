<?php

return [
    'sessions' => [
        'user' => [
            'lifetime' => env('USER_TOKEN_LIFETIME', 525600), // 1 year in minutes
        ],
        'admin' => [
            'lifetime' => env('ADMIN_TOKEN_LIFETIME', 20), // 20 minutes
        ],
    ],
    'notifications' => [
        'admin' => [
            'login' => [
                'link' => route('auth.admins.login.verify'),
                'expire' => env('ADMIN_LOGIN_RESET_EXPIRE', 15), // минуты
            ],
            'reset_password' => [
                'link' => route('auth.admins.password.verify'),
                'expire' => env('ADMIN_PASSWORD_RESET_EXPIRE', 60), // минуты
            ],
        ],
    ],
];
