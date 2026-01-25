<?php

namespace Modules\Auth\Services;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;
use Modules\Auth\Contracts\HasType;
use Modules\Auth\Repositories\AdminRepository;
use Modules\Auth\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        protected UserRepository $userRepository,
        protected AdminRepository $adminRepository,
        protected TokenService $tokenService
    ) {}

    public function login(HasType $user, array $credentials): array
    {
        $this->validateCredentials($user, $credentials['password']);

        event(new Login(request(), $user, $remember = false));

        return $this->tokenService->createToken(
            $user,
            $user->getType(),
            config("auth-module.sessions.{$user->getType()}.lifetime")
        );
    }

    public function logout(HasType $user): void
    {
        $user->tokens()->delete();
    }

    protected function validateCredentials(HasType $user, string $password): void
    {
        if (!$user instanceof \Illuminate\Contracts\Auth\Authenticatable) {
            throw new \LogicException('User must implement Authenticatable contract');
        }

        if (!Hash::check($password, $user->getAuthPassword())) {
            throw new \Exception('Invalid credentials');
        }
    }
}
