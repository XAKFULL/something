<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\Models\Admin;
use Modules\Auth\Http\Requests\Admin\LoginRequest;
use Modules\Auth\Http\Requests\Admin\ForgotPasswordRequest;
use Modules\Auth\Repositories\AdminRepository;
use Modules\Auth\Services\AuthService;
use Modules\Auth\Services\PasswordResetService;
use Modules\Auth\Transformers\AdminResource;

/**
 * @group Admins
 */
class AdminAuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
        protected AdminRepository $adminRepository,
        protected PasswordResetService $resetService
    ) {}

    /**
     * @unauthenticated
     * @bodyParam login string required Логин или email. Example: admin
     * @bodyParam password string required Пароль. Example: 12345678
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $admin = $this->adminRepository->findByLogin($request->validated());

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json(
            $this->authService->login($admin, $request->validated())
        );
    }

    /**
     * @unauthenticated
     * @bodyParam email string required Email администратора. Example: admin@example.com
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $admin = $this->adminRepository->findByCredentials(['email' => $request->email]);

        if ($admin) {
            $this->resetService->sendResetLink($admin);
        }

        return response()->json([
            'message' => 'Ссылка для сброса пароля отправлена на email'
        ]);
    }

    /**
     * @unauthenticated
     * @urlParam token string required Токен сброса пароля. Example: abcdef123456
     * @bodyParam email string required Email администратора. Example: admin@admin.ru
     * @bodyParam password string required Новый пароль. Example: newsecret
     */
    public function resetPassword(string $token, ForgotPasswordRequest $request): JsonResponse
    {
        $admin = $this->adminRepository->findByCredentials(['email' => $request->email]);

        if (!$admin || $admin->remember_token !== $token) {
            return response()->json(['error' => 'Invalid token'], 400);
        }

        $this->resetService->resetPassword($admin, $request->password);

        return response()->json([
            'message' => 'Пароль успешно изменен'
        ]);
    }

    /**
     * @subgroup Авторизован
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout(auth('admin')->user());

        return response()->json(null, 204);
    }

    /**
     * @subgroup Авторизован
     */
    public function me(): JsonResponse
    {
        return response()->json(
            new AdminResource(auth('admin')->user())
        );
    }
}
