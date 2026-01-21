<?php

use Laravel\Passport\Passport;
use Modules\Auth\Models\Administrator;

it('admin can get oauth token', function () {
    $admin = Administrator::factory()->create();
    Passport::actingAs($admin, ['admin-access'], 'admin-api');

    $response = $this->postJson('/admin/oauth/token', [
        'grant_type' => 'password',
        'client_id' => config('passport.admin_client.id'),
        'client_secret' => config('passport.admin_client.secret'),
        'username' => $admin->email,
        'password' => 'password',
        'scope' => 'admin-access'
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure(['access_token', 'refresh_token']);
});
