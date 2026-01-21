<?php
namespace Modules\Auth\Repositories;

use Modules\Auth\Models\Administrator;

class AdminRepository
{
    public function __construct(protected Administrator $model) {}

    public function findByEmail(string $email): ?object
    {
        return $this->model->where('email', $email)->first();
    }
}
