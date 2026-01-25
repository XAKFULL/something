<?php


use Modules\Auth\Models\User;
use Modules\Auth\Contracts\HasType;

test('user model implements has type contract', function () {
    $user = new User();
    expect($user)->toBeInstanceOf(HasType::class);
});

test('user returns correct type', function () {
    $user = new User();
    expect($user->getType())->toBe('user');
});
