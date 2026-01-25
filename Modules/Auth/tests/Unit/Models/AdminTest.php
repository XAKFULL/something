<?php


use Modules\Auth\Models\Admin;
use Modules\Auth\Contracts\HasType;

test('admin model implements has type contract', function () {
    $admin = new Admin();
    expect($admin)->toBeInstanceOf(HasType::class);
});

test('admin returns correct type', function () {
    $admin = new Admin();
    expect($admin->getType())->toBe('admin');
});
