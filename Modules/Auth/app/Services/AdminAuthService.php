<?php

namespace Modules\Auth\Services;

use Illuminate\Auth\Events\Login;
use Modules\Auth\Notifications\AdminLoginLinkNotification;
use Modules\Auth\Notifications\AdminResetPasswordNotification;
use Modules\Auth\Repositories\AdminRepository;

class AdminAuthService extends AuthService
{
    public function getRepository(): string
    {
        return AdminRepository::class;
    }

    public function getGuardName(): string
    {
        return 'admin';
    }

    public function sendResetPasswordLink(string $login): void
    {
        $this->adminRepository->findByLogin($login)->notify(new AdminResetPasswordNotification);
    }

    public function sendLoginLink(string $login): void
    {
        $this->adminRepository->findByLogin($login)->notify(new AdminLoginLinkNotification);
    }

    public function resetPassword(string $login, string $password): void
    {
        $this->adminRepository->changePassword($login, $password);
    }

    public function loginWithoutPassword(string $login, bool $remember = false): \Laravel\Passport\PersonalAccessTokenResult
    {
        $user = $this->adminRepository->findByLogin($login);

        if (! $user) {
            throw new \InvalidArgumentException('Invalid credentials');
        }

        event(new Login($this->getGuardName(), $user, $remember));

        return $user->createToken($user->getType(), ['*']);
    }
}
