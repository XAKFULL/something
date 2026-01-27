<?php

namespace Modules\Auth\Repositories;

use Modules\Auth\Models\Admin;

class AdminRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Admin::class;
    }

    protected function getLoginField(): string
    {
        return 'login';
    }

    public function findById(int $id): ?Admin
    {
        return Admin::find($id);
    }

    public function findByLogin(string $login): ?Admin
    {
        return Admin::where('login', $login)->first();
    }

    public function changePassword(string $login, string $password): void
    {
        $admin = $this->findByLogin($login);
        $admin->password = $password;
        $admin->save();
    }
}
