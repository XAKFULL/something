<?php

namespace Modules\Auth\Repositories;

use Modules\Auth\Models\Admin;

class AdminRepository
{
    public function findByEmail(string $email): ?Admin
    {
        return Admin::where('email', $email)->first();
    }

    public function findById(int $id): ?Admin
    {
        return Admin::find($id);
    }

    public function findByLogin(string $login): ?Admin
    {
        return Admin::where('login', $login)->first();
    }

    public function createResetToken(Admin $admin, string $token): void
    {
        $admin->forceFill(['remember_token' => $token])->save();
    }
}
