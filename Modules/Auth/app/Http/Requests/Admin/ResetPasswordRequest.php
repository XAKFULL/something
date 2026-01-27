<?php

namespace Modules\Auth\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @urlParam token string required Токен сброса пароля из письма. Example: abc123def456
 *
 * @bodyParam email string required Email администратора. Example: admin@example.com
 * @bodyParam password string required|min:8 Новый пароль. Example: new_secure_password
 * @bodyParam password_confirmation string required|min:8 Подтверждение пароля. Example: new_secure_password
 */
class ResetPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:admins,email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
        ];
    }

    public function messages(): array
    {
        return [
            'password.confirmed' => 'Пароли не совпадают',
            'password.min' => 'Пароль должен содержать минимум 8 символов',
        ];
    }
}
