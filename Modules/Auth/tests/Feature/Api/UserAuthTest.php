<?php

use Modules\Auth\Models\User;

test('user can login successfully', function () {
    $user = createTestUser();

    $response = $this->postJson('/api/auth/users/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'access_token',
            'token_type',
            'expires_in',
            'user' => ['id', 'email', 'created_at', 'updated_at']
        ])
        ->assertJsonFragment(['email' => $user->email]);

    // Проверяем время жизни токена (1 год = 525600 минут)
    $this->assertEquals(525600 * 60, $response->json('expires_in'));
});

test('user cannot login with invalid credentials', function (string $field, $value) {
    $user = createTestUser();

    $payload = [
        'email' => $user->email,
        'password' => 'password123',
    ];
    $payload[$field] = $value;

    $this->postJson('/api/auth/users/login', $payload)
        ->assertStatus(401)
        ->assertJson(['error' => 'Unauthorized']);
})->with([
    ['email', 'invalid@example.com'],
    ['password', 'wrongpassword'],
    ['email', null],
    ['password', null],
]);

test('unauthenticated user cannot access protected routes', function ($method, $uri) {
    $routes = [
        ['GET', '/api/auth/users/me'],
        ['POST', '/api/auth/users/logout'],
    ];

    foreach ($routes as [$method, $uri]) {
        $method = strtoupper($method).'Json';
        $this->$method($uri)
            ->assertStatus(401)
            ->assertJsonStructure(['message']);
    }
})->skip();

test('authenticated user can get their profile', function () {
    $user = createTestUser();
    $tokens = loginUser($user);

    $this->withHeader('Authorization', 'Bearer ' . $tokens['access_token'])
        ->getJson('/api/auth/users/me')
        ->assertStatus(200)
        ->assertJsonStructure(['id', 'email', 'created_at', 'updated_at'])
        ->assertJsonFragment(['email' => $user->email]);
});

test('user can logout successfully', function () {
    $user = createTestUser();
    $tokens = loginUser($user);

    $this->withHeader('Authorization', 'Bearer ' . $tokens['access_token'])
        ->postJson('/api/auth/users/logout')
        ->assertStatus(204);

    // Проверяем что токен больше не работает
    $this->withHeader('Authorization', 'Bearer ' . $tokens['access_token'])
        ->getJson('/api/auth/users/me')
        ->assertStatus(401);
});

test('user token expires after configured time', function () {
    // Изменяем время жизни токена для теста
    config(['auth-module.sessions.user.lifetime' => 1]); // 1 минута

    $user = createTestUser();
    $tokens = loginUser($user);

    // Имитируем прошедшее время
    $token = $user->tokens()->first();
    $token->expires_at = now()->subMinute();
    $token->save();

    $this->withHeader('Authorization', 'Bearer ' . $tokens['access_token'])
        ->getJson('/api/auth/users/me')
        ->assertStatus(401);
})->group('token_expiration');

test('login request validation rules', function ($field, $value, $expectedError) {
    $user = createTestUser();

    $payload = [
        'email' => $field === 'email' ? $value : $user->email,
        'password' => $field === 'password' ? $value : 'password123',
    ];

    $this->postJson('/api/auth/users/login', $payload)
        ->assertStatus(422)
        ->assertJsonValidationErrors([$field => $expectedError]);
})->with([
    ['email', null, 'Поле email обязательно для заполнения.'],
    ['email', 'invalid-email', 'Поле email должно быть действительным адресом электронной почты.'],
    ['email', 'nonexistent@example.com', 'Пользователь с таким email не найден'],
    ['password', null, 'Поле password обязательно для заполнения.'],
    ['password', 'short', 'Пароль должен содержать минимум 8 символов'],
]);
