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
        // Mendaftarkan dan memanggil seluruh seeder secara berurutan
        $this->call([
            AdminSeeder::class,    // Mengisi akun master Super Admin utama
            CampsiteSeeder::class, // Mengisi master data slot area perkemahan
        ]);
    }
}