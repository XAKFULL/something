<?php


use Modules\Auth\Repositories\AdminRepository;
use Modules\Auth\Models\Admin;

test('admin repository can find by credentials', function () {
    $admin = createTestAdmin();
    $repository = app(AdminRepository::class);

    $foundByEmail = $repository->findByCredentials(['email' => $admin->email]);
    expect($foundByEmail)->toBeInstanceOf(Admin::class)
        ->and($foundByEmail->id)->toBe($admin->id);

    $foundByLogin = $repository->findByCredentials(['login' => $admin->login]);
    expect($foundByLogin)->toBeInstanceOf(Admin::class)
        ->and($foundByLogin->id)->toBe($admin->id);

    $notFound = $repository->findByCredentials(['email' => 'nonexistent@example.com']);
    expect($notFound)->toBeNull();
});

test('admin repository can create reset token', function () {
    $admin = createTestAdmin();
    $repository = app(AdminRepository::class);

    $token = 'test_token_' . now()->timestamp;
    $repository->createResetToken($admin, $token);

    $this->assertEquals($token, $admin->fresh()->remember_token);
});
