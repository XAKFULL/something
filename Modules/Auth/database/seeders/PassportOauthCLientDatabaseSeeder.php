<?php

namespace Modules\Auth\Database\Seeders;

use DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Laravel\Passport\ClientRepository;

class PassportOauthCLientDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(ClientRepository $clients): void
    {
        // Проверяем, существуют ли таблицы Passport (защита от запуска до миграций)
        if (! Schema::hasTable('oauth_clients')) {
            $this->command?->warn('Passport tables not found. Skipping password grant client creation.');

            return;
        }

        // Проверяем, существует ли уже Password Grant Client
        $existing = DB::table('oauth_clients')
            ->whereIn('name', ['Admin panel', 'Frontend'])
            ->whereRevoked(false)
            ->exists();

        if ($existing) {
            $this->command?->info('Password grant client already exists. Skipping.');

            return;
        }

        // Создаём клиента
        $client = $clients->createPasswordGrantClient(
            'Admin panel',
            'admins',
            true
        );

        $this->command?->info('✅ Password Admin Grant Client created!');
        $this->command?->line("   ID: {$client->id}");
        $this->command?->line("   Secret: {$client->secret}");

        $client = $clients->createPasswordGrantClient(
            'Frontend',
            'users',
            false
        );

        $this->command?->info('✅ Password Frontend Grant Client created!');
        $this->command?->line("   ID: {$client->id}");
        $this->command?->line("   Secret: {$client->secret}");
        // $this->call([]);
    }
}
