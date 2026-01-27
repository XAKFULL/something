<?php

namespace Modules\Auth\Services;

use Modules\Auth\Repositories\UserRepository;

class UserAuthService extends AuthService
{
    public function getRepository(): string
    {
        return UserRepository::class;
    }

    public function getGuardName(): string
    {
        return 'user';
    }
}
