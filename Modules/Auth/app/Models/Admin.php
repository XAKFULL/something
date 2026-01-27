<?php

namespace Modules\Auth\Models;

use Illuminate\Auth\Passwords\CanResetPassword;

class Admin extends BaseUser
{
    use CanResetPassword;

    protected $table = 'admins';

    protected $fillable = ['login', 'email', 'password'];

    public function getType(): string
    {
        return 'admin';
    }
}
