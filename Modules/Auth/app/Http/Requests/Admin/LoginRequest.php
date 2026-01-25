<?php

namespace Modules\Auth\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @bodyParam login string|required|without_spaces Логин или email администратора. Example: admin
 * @bodyParam password string required Пароль администратора. Example: admin_secure_pass
 */
class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'login' => 'required|string|min:6',
            'password' => 'required|string|min:6',
        ];
    }
}
