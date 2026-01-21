<?php
namespace Modules\Auth\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class Administrator extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'administrators';
    protected $fillable = ['email', 'password', 'full_name'];
    protected $hidden = ['password'];
}
