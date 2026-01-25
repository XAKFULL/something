<?php


namespace Modules\Auth\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @bodyParam email string required Email администратора для сброса пароля. Example: admin@example.com
 */
class ForgotPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:admins,email',
        ];
    }

    public function messages(): array
    {
        return [
            'email.exists' => 'Администратор с таким email не зарегистрирован',
        ];
    }
}
