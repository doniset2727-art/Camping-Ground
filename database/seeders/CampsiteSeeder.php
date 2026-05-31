<?php

namespace Database\Seeders;

use App\Models\Campsite;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CampsiteSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'The Whispering River (Slot A)',
                'category' => 'Executive Riverside',
                'price_per_night' => 350000,
                'capacity' => 4,
                'description' => 'Bangun tidur langsung disambut suara aliran sungai. Area terluas dengan akses privat ke tepi air.',
                'image' => 'riverside.jpeg'
            ],
            [
                'name' => 'The Misty Pines (Slot B)',
                'category' => 'Authentic Forest',
                'price_per_night' => 200000,
                'capacity' => 2,
                'description' => 'Spot paling sejuk di bawah naungan pohon pinus tua. Cocok untuk healing dan udara ekstra segar.',
                'image' => 'forest.jpeg'
            ],
            [
                'name' => 'Family Cloud Deck (Slot C)',
                'category' => 'Premium Decking',
                'price_per_night' => 550000,
                'capacity' => 8,
                'description' => 'Dek kayu raksasa yang aman untuk anak-anak. Fasilitas api unggun komunal tepat di depan tenda.',
                'image' => 'family.jpeg'
            ],
        ];

        foreach ($data as $item) {
            // AMAN: Menggunakan firstOrCreate agar jika nama slot sudah ada, data tidak akan digandakan
            Campsite::firstOrCreate(
                ['name' => $item['name']], // Kunci pengecekan keunikan data
                [
                    'slug'            => Str::slug($item['name']),
                    'category'        => $item['category'],
                    'price_per_night' => $item['price_per_night'],
                    'capacity'        => $item['capacity'],
                    'description'     => $item['description'],
                    'image'           => $item['image'],
                ]
            );
        }
    }
}