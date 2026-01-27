<?php

namespace Modules\Auth\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @bodyParam email string required Email пользователя. Example: user@example.com
 * @bodyParam password string required Пароль пользователя. Example: secure_password_123
 */
class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8',
        ];
    }

    public function messages(): array
    {
        return [
            'email.exists' => 'Пользователь с таким email не найден',
            'password.min' => 'Пароль должен содержать минимум 8 символов',
        ];
    }
}
