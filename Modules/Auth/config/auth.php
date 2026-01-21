<?php
return [
    'defaults' => [
        'guard' => 'frontend',
        'passwords' => 'users',
    ],
    'guards' => [
        'frontend' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'administrators',
        ],
    ],
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => \Modules\Auth\Models\User::class,
        ],
        'administrators' => [
            'driver' => 'eloquent',
            'model' => \Modules\Auth\Models\Administrator::class,
        ],
    ],
    'session' => [
        'frontend' => 120, // minutes
        'admin' => 30,    // minutes
    ],
    'frontend-api' => [
        'driver' => 'passport',
        'provider' => 'users',
    ],
    'admin-api' => [
        'driver' => 'passport',
        'provider' => 'administrators',
    ],
];
