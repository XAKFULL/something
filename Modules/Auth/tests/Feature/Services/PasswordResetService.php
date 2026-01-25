<?php


use Illuminate\Support\Facades\Notification;
use Modules\Auth\Notifications\AdminResetPasswordNotification;
use Modules\Auth\Services\PasswordResetService;

test('password reset service creates valid reset link', function () {
    $admin = createTestAdmin();
    $resetService = app(PasswordResetService::class);

    $link = $resetService->createResetLink($admin);

    expect($link)
        ->toBeString()
        ->toContain('/api/auth/admins/reset-password/')
        ->toContain('email=' . urlencode($admin->email));

    $this->assertNotNull($admin->fresh()->remember_token);
    $this->assertEquals(64, strlen($admin->fresh()->remember_token));
});

test('password reset service sends notification', function () {
    Notification::fake();

    $admin = createTestAdmin();
    $resetService = app(PasswordResetService::class);

    $resetService->sendResetLink($admin);

    Notification::assertSentTo(
        $admin,
        AdminResetPasswordNotification::class,
        function ($notification) use ($admin) {
            $mail = $notification->toMail($admin);
            expect($mail->actionUrl)
                ->toBeString()
                ->toContain('/api/auth/admins/reset-password/');
            return true;
        }
    );
});

test('password reset service resets password correctly', function () {
    $admin = createTestAdmin();
    $resetService = app(PasswordResetService::class);

    $newPassword = 'new_secure_password123';
    $resetService->resetPassword($admin, $newPassword);

    $this->assertTrue(password_verify($newPassword, $admin->fresh()->password));
    $this->assertNull($admin->fresh()->remember_token);
});
