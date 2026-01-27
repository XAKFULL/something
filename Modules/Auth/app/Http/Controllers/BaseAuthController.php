<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Auth\Http\Requests\User\LoginRequest;
use Modules\Auth\Http\Resources\BaseUserResource;
use Modules\Auth\Http\Resources\TokenResource;
use Modules\Auth\Services\AuthService;

abstract class BaseAuthController extends Controller
{
    use ValidatesRequests;

    public function __construct(
        protected AuthService $authService
    ) {}

    public function login(LoginRequest $request): JsonResponse|TokenResource
    {
        try {
            $token = $this->authService->login($request->validated());

            return new TokenResource($token);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Invalid credentials',
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Authentication failed',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal error',
            ], 500);
        }
    }

    public function logout(): JsonResponse
    {
        try {
            $this->authService->logout();

            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Logout failed',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal error',
            ], 500);
        }
    }

    public function me(): JsonResponse
    {
        $user = $this->authService->getUser();

        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json(new BaseUserResource($user));
    }
}
