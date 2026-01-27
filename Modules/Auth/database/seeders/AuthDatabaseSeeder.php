<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auth\Models\Admin;
use Modules\Auth\Models\User;

class AuthDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = collect(
            [
                'name' => 'admin',
                'login' => 'admin',
                'password' => '12345678',
                'email' => 'admin@admin.ru',
            ]
        );
        $user = new User;
        $user->fill($data->only('name', 'email', 'password')->toArray());
        $user->save();
        $admin = new Admin;
        $admin->fill($data->only('login', 'email', 'password')->toArray());
        $admin->save();

        $this->call([
            PassportOauthCLientDatabaseSeeder::class,
        ]);
    }
}
