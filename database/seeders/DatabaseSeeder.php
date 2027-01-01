<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil seeder khusus aplikasi PEKA (Akun Admin, User, Gangguan, Gejala, & Aturan)
        $this->call([
            PekaSeeder::class,
        ]);
    }
}