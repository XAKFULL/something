<?php


use Modules\Auth\Services\AuthService;
use Modules\Auth\Services\TokenService;
use Modules\Auth\Models\User;

test('auth service can login user', function () {
    $user = createTestUser();

    $authService = app(AuthService::class);
    $result = $authService->login($user, ['password' => 'password123']);

    expect($result)
        ->toHaveKeys(['access_token', 'token_type', 'expires_in', 'user'])
        ->and($result['user'])->toBeInstanceOf(User::class)
        ->and($result['expires_in'])->toBe(525600 * 60); // 1 год в секундах
});

test('auth service cannot login with invalid password', function () {
    $this->expectException(\Exception::class);
    $this->expectExceptionMessage('Invalid credentials');

    $user = createTestUser();
    $authService = app(AuthService::class);

    $authService->login($user, ['password' => 'wrongpassword']);
});

test('auth service can logout user', function () {
    $user = createTestUser();
    $user->createToken('test_token', ['*'], now()->addHour());

    $this->assertDatabaseHas('oauth_access_tokens', [
        'user_id' => $user->id,
        'revoked' => false,
    ]);

    $authService = app(AuthService::class);
    $authService->logout($user);

    $this->assertDatabaseHas('oauth_access_tokens', [
        'user_id' => $user->id,
        'revoked' => true,
    ]);
});

test('token service creates token with correct expiration', function () {
    $user = createTestUser();
    $tokenService = app(TokenService::class);

    $result = $tokenService->createToken($user, 'user', 30); // 30 минут

    expect($result['expires_in'])->toBe(30 * 60); // в секундах

    $token = $user->tokens()->first();
    $this->assertTrue($token->expires_at->is(now()->addMinutes(30)));
});
