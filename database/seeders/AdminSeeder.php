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
            ['email' => 'admin@skyline.com'], // Kunci pengecekan berbasis email unik
            [
                'first_name'        => 'Admin',
                'last_name'         => 'Skyline',
                'name'              => 'Admin Skyline',
                'password'          => Hash::make('Adminsky2026!'), 
                'phone'             => '081234567890',
                'address'           => 'Kantor Pengelola Skyline Grounds',
                'city'              => 'Bekasi',        // SINKRON DATABASE BARU
                'country'           => 'Indonesia',     // SINKRON DATABASE BARU
                'role'              => 'admin',         // Hak akses tertinggi sistem
                'email_verified_at' => now(),           // Otomatis aktif bypass OTP
            ]
        );
    }
}