<?php

namespace Modules\Auth\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User as BaseUser;
use Laravel\Passport\HasApiTokens;
use Modules\Auth\Contracts\HasType;

class Admin extends BaseUser implements HasType
{
    use HasApiTokens;

    protected $table = 'admins';
    protected $fillable = ['login', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'password' => 'hash',
    ];

    public function getType(): string
    {
        return 'admin';
    }
}
