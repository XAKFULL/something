<?php

namespace Modules\Auth\Repositories;

use Modules\Auth\Models\User;

class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function create(array $data): User
    {
        $user = new User();
        $user->fill($data);
        $user->save();

        return $user;
    }
}
