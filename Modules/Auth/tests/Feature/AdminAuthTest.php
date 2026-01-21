<?php

use Modules\Auth\Models\Administrator;

it('administrator can login', function () {
$user = Administrator::factory()->create(['password' => bcrypt('secret123')]);

$response = $this->post(route('backend.login'), [
'email' => $user->email,
'password' => 'secret123',
]);

$response->assertRedirect('/dashboard');
$this->assertAuthenticatedAs($user, 'administrator');
});

