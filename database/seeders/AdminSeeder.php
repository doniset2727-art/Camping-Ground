<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@skyline.com'], 
            [
                'name' => 'Admin Skyline',
                'password' => Hash::make('Adminsky2026!'), 
                'role' => 'admin',
            ]
        );
    }
}