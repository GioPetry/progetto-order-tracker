<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crea 10 clienti, e per ogni cliente crea 3 ordini
        Client::factory(10)
            ->hasOrders(3)
            ->create();

        // Crea un utente di test per accedere al pannello
        User::factory()->create([
            'name' => 'Admin Selexi',
            'email' => 'admin@selexi.com',
            'password' => bcrypt('assumete_gio'),
        ]);
    }
}
