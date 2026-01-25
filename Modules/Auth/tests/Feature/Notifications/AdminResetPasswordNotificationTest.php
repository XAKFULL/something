<?php

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Modules\Auth\Notifications\AdminResetPasswordNotification;

test('notification sends email with valid reset link', function () {
    Queue::fake();
    Notification::fake();

    $admin = createTestAdmin();
    $token = 'test_token_' . now()->timestamp;

    $notification = new AdminResetPasswordNotification($token);

    Notification::send($admin, $notification);

    Notification::assertSentTo(
        $admin,
        AdminResetPasswordNotification::class,
        function ($notification, $channels) use ($admin, $token) {
            $mail = $notification->toMail($admin);

            // Проверяем содержимое email
            expect($mail->subject)->toBe('Сброс пароля администратора');
            expect($mail->actionText)->toBe('Сбросить пароль');

            // Проверяем валидность ссылки
            $url = parse_url($mail->actionUrl);
            $queryParams = [];
            parse_str($url['query'], $queryParams);

            expect($queryParams)->toHaveKey('signature');
            expect($queryParams)->toHaveKey('expires');
            expect($url['path'])->toContain('reset-password/' . $token);

            return true;
        }
    );
});

test('notification creates database record', function () {
    $admin = createTestAdmin();
    $token = 'test_token_' . now()->timestamp;

    $notification = new AdminResetPasswordNotification($token);
    $data = $notification->toDatabase($admin);

    expect($data)->toBeArray()
        ->toHaveKey('type', 'password_reset')
        ->toHaveKey('token', $token)
        ->toHaveKey('email', $admin->email)
        ->toHaveKey('expires_at')
        ->toHaveKey('action_url');

    // Проверяем валидность URL
    $url = parse_url($data['action_url']);
    expect($url['path'])->toContain('reset-password/' . $token);
});
