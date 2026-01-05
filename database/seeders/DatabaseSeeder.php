<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            AdminSeeder::class,
            PoliSeeder::class,
            DokterSeeder::class,
            PasienSeeder::class,
            UserSeeder::class, // Create users for pasiens
            RiwayatMedisSeeder::class,
            JadwalSeeder::class,
        ]);
    }
}
