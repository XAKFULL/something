<?php

namespace Modules\Auth\Services;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Modules\Auth\Models\BaseUser;

abstract class AuthService
{
    abstract public function getGuardName(): string;

    abstract public function getRepository(): string;

    protected $repository;

    public function __construct()
    {
        $this->repository = app($this->getRepository());
    }

    public function getUser(): ?BaseUser
    {
        $user = auth($this->getGuardName())->user();

        if ($user && ! $user instanceof BaseUser) {
            throw new \RuntimeException(
                sprintf('User must be instance of BaseUser, %s given', get_class($user))
            );
        }

        return $user;
    }

    public function login(array $credentials): \Laravel\Passport\PersonalAccessTokenResult
    {
        $user = $this->repository->findByCredentials($credentials);

        if (! $user) {
            throw new \InvalidArgumentException('Invalid credentials');
        }

        if (! $this->repository->verifyPassword($user, $credentials['password'])) {
            throw new \InvalidArgumentException('Invalid credentials');
        }

        event(new Login($this->getGuardName(), $user, (bool) ($credentials['remember'] ?? false)));

        return $user->createToken($user->getType(), ['*']);
    }

    public function logout(): void
    {
        $user = $this->getUser();

        if ($user instanceof BaseUser) {
            $user->tokens()->update(['revoked' => true]);

            event(new Logout($this->getGuardName(), $user));
        }
    }
}
