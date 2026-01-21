<?php

use Modules\Auth\Models\User;

it('user can login', function () {
$user = User::factory()->create(['password' => bcrypt('secret123')]);

$response = $this->post(route('api.login'), [
'email' => $user->email,
'password' => 'secret123',
]);

$response->assertRedirect('/dashboard');
$this->assertAuthenticatedAs($user, 'api');
});

