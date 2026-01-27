<?php

namespace Modules\Auth\Repositories;

use Illuminate\Support\Facades\Hash;
use Modules\Auth\Models\BaseUser;

abstract class BaseRepository
{
    abstract protected function getModelClass(): string;

    abstract protected function getLoginField(): string;

    public function findByCredentials(array $credentials): ?BaseUser
    {
        if (! isset($credentials[$this->getLoginField()])) {
            throw new \Exception('Login field not found');
        }

        return $this->getModelClass()::where($this->getLoginField(), $credentials[$this->getLoginField()])->first();
    }

    public function findByEmail(string $email): ?BaseUser
    {
        return $this->getModelClass()::where('email', $email)->first();
    }

    public function verifyPassword(BaseUser $user, string $plainPassword): bool
    {
        return Hash::check($plainPassword, $user->password);
    }
}
