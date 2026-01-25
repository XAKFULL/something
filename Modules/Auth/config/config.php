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
    'passwords' => [
        'admin' => [
            'expire' => env('ADMIN_PASSWORD_RESET_EXPIRE', 60), // минуты
        ],
    ],

    'login_link' => [
        'valid_minutes' => env('ADMIN_LOGIN_LINK_EXPIRE', 15),
    ],
];
