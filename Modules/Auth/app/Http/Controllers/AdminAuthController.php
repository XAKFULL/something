<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Modules\Auth\Http\Requests\Admin\ForgotPasswordRequest;
use Modules\Auth\Http\Requests\Admin\LoginRequest;
use Modules\Auth\Http\Requests\Admin\ResetPasswordRequest;
use Modules\Auth\Http\Resources\TokenResource;
use Modules\Auth\Services\AdminAuthService;

/**
 * @group Admins
 */
class AdminAuthController extends Controller
{
    public function __construct(
        protected AdminAuthService $authService
    ) {}

    /**
     * Отправить магическую ссылку для сброс пароля
     *
     * @unauthenticated
     *
     * @bodyParam login string required login администратора. Example: admin
     *
     * @response 200 {
     *   "message": "Ссылка для сброса пароля отправлена на вашу почту"
     * }
     */
    public function sendResetPasswordLink(ForgotPasswordRequest $request): JsonResponse
    {
        try {
            $this->authService->sendResetPasswordLink($request->validated('login'));

            return response()->json([
                'message' => 'Ссылка для сброса пароля отправлена на вашу почту',
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Admin not found',
                'message' => 'Администратор с таким логином не найден',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to send link',
                'message' => config('app.debug') ? $e->getMessage() : 'Не удалось отправить ссылку',
            ], 500);
        }
    }

    /**
     * Проверить магическую ссылку для сброса пароля и сменить пароль
     *
     * @unauthenticated
     *
     * @bodyParam email string required email администратора. Example: admin@admin.ru
     * @bodyParam password string required пароль администратора. Example: 12345678
     * @bodyParam password_confirmation string required подтверждение пароля администратора. Example: 12345678
     *
     * @response 200 {
     *   "message": 'Пароль успешно изменён',
     * }
     * @response 403 {
     *   "error": "Invalid signature",
     *   "message": "Ссылка недействительна или истекла"
     * }
     */
    public function verifyResetPasswordLink(ResetPasswordRequest $request): JsonResponse
    {
        $this->checkSignature();

        try {
            $login = $request->validated('login');
            $password = $request->validated('password');

            $this->authService->resetPassword($login, $password);

            return response()->json([
                'message' => 'Пароль успешно изменён',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to reset password',
                'message' => config('app.debug') ? $e->getMessage() : 'Не удалось изменить пароль',
            ], 500);
        }
    }

    /**
     * Отправить магическую ссылку для входа без пароля
     *
     * @unauthenticated
     *
     * @bodyParam login string required login администратора. Example: admin
     *
     * @response 200 {
     *   "message": "Ссылка для входа отправлена на вашу почту"
     * }
     */
    public function sendLoginLink(LoginRequest $request): JsonResponse
    {
        try {
            $this->authService->sendLoginLink($request->validated('login'));

            return response()->json([
                'message' => 'Ссылка для входа отправлена на вашу почту',
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Admin not found',
                'message' => 'Администратор с таким логином не найден',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to send link',
                'message' => config('app.debug') ? $e->getMessage() : 'Не удалось отправить ссылку',
            ], 500);
        }
    }

    /**
     * Проверить магическую ссылку для входа без пароля и авторизовать пользователя
     *
     * @unauthenticated
     *
     * @bodyParam login string required login администратора. Example: admin
     *
     * @response 200 {
     *   "access_token": "1|abcdefghijklmnopqrstuvwxyz",
     *   "token_type": "Bearer",
     *   "expires_in": 31536000,
     *   "user": {
     *     "id": 1,
     *     "email": "admin@admin.ru"
     *   }
     * }
     * @response 403 {
     *   "error": "Invalid signature",
     *   "message": "Ссылка недействительна или истекла"
     * }
     */
    public function verifyLoginLink(LoginRequest $request): TokenResource|JsonResponse
    {
        // Проверяем подпись запроса
        $this->checkSignature();

        try {
            $login = $request->validated('login');

            // Аутентифицируем администратора и получаем токен
            $token = $this->authService->loginWithoutPassword($login);

            return new TokenResource($token);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Authentication failed',
                'message' => config('app.debug') ? $e->getMessage() : 'Не удалось выполнить вход',
            ], 500);
        }
    }

    /**
     * Проверка магической ссылки
     */
    protected function checkSignature(bool $absolute = true)
    {
        if (! request()->hasValidSignature($absolute)) {
            throw new InvalidSignatureException;
        }
    }
}
