<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\Auth\Models\Admin;
use Modules\Auth\Models\User;
use Modules\Auth\Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class, WithFaker::class)->in('Feature')->group('Auth');
uses(TestCase::class)->in('Unit')->group('Auth');

function createTestUser(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'email' => 'user@example.com',
        'password' => bcrypt('password123'),
    ], $attributes));
}

function createTestAdmin(array $attributes = []): Admin
{
    return Admin::factory()->create(array_merge([
        'login' => 'superadmin',
        'email' => 'admin@example.com',
        'password' => bcrypt('adminpassword123'),
    ], $attributes));
}

function loginUser(User $user): array
{
    $response = test()->postJson('/api/auth/users/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    return $response->json();
}

function loginAdmin(Admin $admin): array
{
    $response = test()->postJson('/api/auth/admins/login', [
        'login' => $admin->login,
        'password' => 'adminpassword123',
    ]);

    return $response->json();
}
