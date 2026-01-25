<?php


use Modules\Auth\Repositories\UserRepository;
use Modules\Auth\Models\User;

test('user repository can find by email', function () {
    $user = createTestUser();
    $repository = app(UserRepository::class);

    $found = $repository->findByEmail($user->email);
    expect($found)->toBeInstanceOf(User::class)
        ->and($found->id)->toBe($user->id);

    $notFound = $repository->findByEmail('nonexistent@example.com');
    expect($notFound)->toBeNull();
});

test('user repository can create user', function () {
    $repository = app(UserRepository::class);

    $user = $repository->create([
        'email' => 'newuser@example.com',
        'password' => 'password123',
    ]);

    expect($user)->toBeInstanceOf(User::class)
        ->and($user->email)->toBe('newuser@example.com')
        ->and(password_verify('password123', $user->password))->toBeTrue();
});
