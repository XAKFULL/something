<?php

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Modules\Auth\Models\Admin;
use Modules\Auth\Notifications\AdminResetPasswordNotification;

test('admin can login successfully', function () {
    $admin = createTestAdmin();

    $response = $this->postJson('/api/auth/admins/login', [
        'login' => $admin->login,
        'password' => 'adminpassword123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'access_token',
            'token_type',
            'expires_in',
            'user' => ['id', 'login', 'email', 'created_at', 'updated_at']
        ])
        ->assertJsonFragment(['login' => $admin->login]);

    // Проверяем время жизни токена (20 минут)
    $this->assertEquals(20 * 60, $response->json('expires_in'));
});

test('admin can login with email instead of login', function () {
    $admin = createTestAdmin();

    $response = $this->postJson('/api/auth/admins/login', [
        'login' => $admin->email,
        'password' => 'adminpassword123',
    ]);

    $response->assertStatus(200)
        ->assertJsonFragment(['email' => $admin->email]);
});

test('admin cannot login with invalid credentials', function (string $field, $value) {
    $admin = createTestAdmin();

    $payload = [
        'login' => $admin->login,
        'password' => 'adminpassword123',
    ];
    $payload[$field] = $value;

    $this->postJson('/api/auth/admins/login', $payload)
        ->assertStatus(401)
        ->assertJson(['error' => 'Unauthorized']);
})->with([
    ['login', 'invalidlogin'],
    ['login', 'invalid@example.com'],
    ['password', 'wrongpassword'],
    ['login', null],
    ['password', null],
]);

test('admin can request password reset', function () {
    Notification::fake();

    $admin = createTestAdmin();

    $this->postJson('/api/auth/admins/forgot-password', [
        'email' => $admin->email,
    ])
        ->assertStatus(200)
        ->assertJson(['message' => 'Ссылка для сброса пароля отправлена на email']);

    Notification::assertSentTo(
        $admin,
        AdminResetPasswordNotification::class,
        function ($notification, $channels) use ($admin) {
            $link = $notification->toMail($admin)->actionUrl;

            // Проверяем формат ссылки
            $this->assertStringContainsString('/api/auth/admins/reset-password/', $link);
            $this->assertStringContainsString('email=' . urlencode($admin->email), $link);

            // Проверяем что токен сохранен в БД
            $this->assertNotNull($admin->fresh()->remember_token);
            return true;
        }
    );
});

test('password reset request validation', function ($field, $value, $expectedError) {
    $admin = createTestAdmin();

    $payload = [
        'email' => $field === 'email' ? $value : $admin->email,
    ];

    $this->postJson('/api/auth/admins/forgot-password', $payload)
        ->assertStatus(422)
        ->assertJsonValidationErrors([$field => $expectedError]);
})->with([
    ['email', null, 'Поле email обязательно для заполнения.'],
    ['email', 'invalid-email', 'Поле email должно быть действительным адресом электронной почты.'],
    ['email', 'nonexistent@example.com', 'Администратор с таким email не зарегистрирован'],
]);

test('admin can reset password with valid token', function () {
    $admin = createTestAdmin();
    $token = 'valid_token_' . now()->timestamp;

    $admin->forceFill(['remember_token' => $token])->save();

    URL::shouldReceive('temporarySignedRoute')
        ->andReturn("http://test.com/reset?token={$token}");

    $newPassword = 'new_secure_password123';

    $this->postJson("/api/auth/admins/reset-password/{$token}", [
        'email' => $admin->email,
        'password' => $newPassword,
        'password_confirmation' => $newPassword,
    ])
        ->assertStatus(200)
        ->assertJson(['message' => 'Пароль успешно изменен']);

    // Проверяем что пароль обновлен
    $this->assertTrue(password_verify($newPassword, $admin->fresh()->password));
    // Проверяем что токен сброшен
    $this->assertNull($admin->fresh()->remember_token);
});

test('admin cannot reset password with invalid token', function ($token, $email, $status, $error) {
    $admin = createTestAdmin();
    $admin->forceFill(['remember_token' => 'valid_token'])->save();

    $newPassword = 'new_secure_password123';

    $this->postJson("/api/auth/admins/reset-password/{$token}", [
        'email' => $email,
        'password' => $newPassword,
        'password_confirmation' => $newPassword,
    ])
        ->assertStatus($status)
        ->assertJson(['error' => $error]);
})->with([
    // Неверный токен
    ['invalid_token', 'admin@example.com', 400, 'Invalid token'],
    // Неверный email
    ['valid_token', 'wrong@example.com', 400, 'Invalid token'],
    // Просроченный токен (смоделируем через отсутствие токена)
    ['', 'admin@example.com', 404, 'Not Found'],
]);

test('reset password validation rules', function ($field, $value, $expectedError) {
    $admin = createTestAdmin();
    $token = 'valid_token';
    $admin->forceFill(['remember_token' => $token])->save();

    $payload = [
        'email' => $admin->email,
        'password' => 'new_secure_password123',
        'password_confirmation' => 'new_secure_password123',
    ];

    if ($field === 'token') {
        $uri = "/api/auth/admins/reset-password/invalid_token";
    } else {
        $uri = "/api/auth/admins/reset-password/{$token}";
        $payload[$field] = $value;
    }

    $this->postJson($uri, $payload)
        ->assertStatus(422)
        ->assertJsonValidationErrors([$field => $expectedError]);
})->with([
    ['token', null, 'Not Found'],
    ['email', null, 'Поле email обязательно для заполнения.'],
    ['email', 'invalid-email', 'Поле email должно быть действительным адресом электронной почты.'],
    ['password', null, 'Поле password обязательно для заполнения.'],
    ['password', 'short', 'Пароль должен содержать минимум 8 символов'],
    ['password_confirmation', 'mismatch', 'Пароли не совпадают'],
]);

test('admin token expires after 20 minutes of inactivity', function () {
    $admin = createTestAdmin();
    $tokens = loginAdmin($admin);

    // Имитируем 20 минут неактивности
    $token = $admin->tokens()->first();
    $token->last_used_at = now()->subMinutes(21);
    $token->save();

    $this->withHeader('Authorization', 'Bearer ' . $tokens['access_token'])
        ->getJson('/api/auth/admins/me')
        ->assertStatus(401);
})->group('token_expiration');

test('admin token remains valid with activity', function () {
    $admin = createTestAdmin();
    $tokens = loginAdmin($admin);

    // Имитируем активность каждые 15 минут
    $token = $admin->tokens()->first();
    $token->last_used_at = now()->subMinutes(15);
    $token->save();

    $this->withHeader('Authorization', 'Bearer ' . $tokens['access_token'])
        ->getJson('/api/auth/admins/me')
        ->assertStatus(200);
})->group('token_expiration');
