<?php

namespace Database\Seeders;

use App\Models\CampingGround; // Sinkron dengan nama model utama
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CampsiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'The Whispering River (Slot A)',
                'category' => 'Regular Camp', // DISESUAIKAN dengan kelompok di Landing Page
                'price_per_night' => 350000,
                'capacity' => 4,
                'description' => 'Bangun tidur langsung disambut suara aliran sungai. Area terluas dengan akses privat ke tepi air.',
                'image' => 'riverside.jpeg'
            ],
            [
                'name' => 'The Misty Pines (Slot B)',
                'category' => 'Glamping Luxe', // DISESUAIKAN dengan kelompok di Landing Page
                'price_per_night' => 200000,
                'capacity' => 2,
                'description' => 'Spot paling sejuk di bawah naungan pohon pinus tua. Cocok untuk healing dan udara ekstra segar.',
                'image' => 'forest.jpeg'
            ],
            [
                'name' => 'Family Cloud Deck (Slot C)',
                'category' => 'Explore Slots', // DISESUAIKAN dengan kelompok di Landing Page
                'price_per_night' => 550000,
                'capacity' => 8,
                'description' => 'Dek kayu raksasa yang aman untuk anak-anak. Fasilitas api unggun komunal tepat di depan tenda.',
                'image' => 'family.jpeg'
            ],
        ];

        foreach ($data as $item) {
            // Melakukan insert data jika nama tempat camping belum terdaftar di database
            CampingGround::updateOrCreate(
                ['name' => $item['name']], // Kunci pengecekan keunikan data
                [
                    'slug'            => Str::slug($item['name']),
                    'category'        => $item['category'],
                    'price_per_night' => $item['price_per_night'],
                    'capacity'        => $item['capacity'],
                    'description'     => $item['description'],
                    'image'           => $item['image'],
                    'is_active'       => true, // Status aktif eksplisit agar langsung tampil
                ]
            );
        }
    }
}