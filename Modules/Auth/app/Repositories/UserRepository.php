<?php
namespace Modules\Auth\Repositories;

use Modules\Auth\Models\User;

class UserRepository
{
    public function __construct(protected User $model) {}

    public function findByEmail(string $email): ?object
    {
        return $this->model->where('email', $email)->first();
    }
}
