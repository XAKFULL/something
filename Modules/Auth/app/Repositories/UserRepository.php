<?php

namespace Modules\Auth\Repositories;

use Modules\Auth\Models\User;

class UserRepository extends BaseRepository
{
    public function getModelClass(): string
    {
        return User::class;
    }

    protected function getLoginField(): string
    {
        return 'email';
    }
}
