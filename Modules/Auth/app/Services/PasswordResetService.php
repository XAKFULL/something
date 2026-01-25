<?php

namespace Modules\Auth\Services;

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Modules\Auth\Models\Admin;
use Modules\Auth\Notifications\AdminResetPasswordNotification;

class PasswordResetService
{
    public function sendResetLink(Admin $admin): void
    {
        $token = $this->createToken();
        $this->saveToken($admin, $token);

        Notification::send($admin, new AdminResetPasswordNotification(
            $token,
            config('auth-module.passwords.admin.expire')
        ));
    }

    public function sendLoginLink(Admin $admin): void
    {
        $token = $this->createToken();
        $this->saveToken($admin, $token);

        Notification::send($admin, new AdminLoginLinkNotification(
            $token,
            config('auth-module.login_link.valid_minutes', 15)
        ));
    }

    protected function createToken(): string
    {
        return Str::random(64);
    }

    protected function saveToken(Admin $admin, string $token): void
    {
        $admin->forceFill(['remember_token' => $token])->save();
    }

    // ... остальные методы
}
