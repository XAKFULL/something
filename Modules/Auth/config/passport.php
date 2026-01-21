<?php

return [
    'clients' => [
        'frontend' => [
            'id' => env('PASSPORT_FRONTEND_CLIENT_ID'),
            'secret' => env('PASSPORT_FRONTEND_CLIENT_SECRET'),
        ],
        'admin' => [
            'id' => env('PASSPORT_ADMIN_CLIENT_ID'),
            'secret' => env('PASSPORT_ADMIN_CLIENT_SECRET'),
        ],
    ],
    'token_ttl' => [
        'frontend' => 3600, // 1 час
        'admin' => 1800,    // 30 минут
    ],
];
