<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Manggil CampsiteSeeder
        $this->call([
            CampsiteSeeder::class,
        ]);
    }
}