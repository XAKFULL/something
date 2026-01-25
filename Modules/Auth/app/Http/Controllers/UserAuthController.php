<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Auth\Http\Requests\User\LoginRequest;
use Modules\Auth\Repositories\UserRepository;
use Modules\Auth\Services\AuthService;
use Modules\Auth\Services\TokenService;
use Modules\Auth\Transformers\UserResource;
/**
 * @group Users
*/
class UserAuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
        protected TokenService $tokenService,
        protected UserRepository $userRepository
    ) {}

    /**
     * @unauthenticated
     * @bodyParam email string required Email пользователя. Example: admin@admin.ru
     * @bodyParam password string required Пароль пользователя. Example: 12345678
     * @response {
     *   "access_token": "1|abcdefghijklmnopqrstuvwxyz",
     *   "token_type": "Bearer",
     *   "expires_in": 31536000,
     *   "user": {
     *     "id": 1,
     *     "email": "admin@admin.ru"
     *   }
     * }
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = $this->userRepository->findByEmail($request->email);

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json(
            $this->authService->login($user, $request->validated())
        );
    }

    /**
     * @subgroup Авторизован
     * @authenticated
     * @response 204
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout(auth('user')->user());

        return response()->json(null, 204);
    }

    /**
     * @subgroup Авторизован
     * @authenticated
     * @response {
     *   "id": 1,
     *   "email": "user@example.com"
     * }
     */
    public function me(): JsonResponse
    {
        return response()->json(
            new UserResource(auth('user')->user())
        );
    }
}
