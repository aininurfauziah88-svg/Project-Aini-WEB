<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DigitalArtSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('digital_art')->insert([
            [
                'title' => 'Dreamy Sunset',
                'artist' => 'Aini Art Studio',
                'resolution' => '4000 x 3000 px',
                'price' => 250000,
                'image' => 'dreamy-sunset.png',
                'software_used' => 'Adobe Photoshop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Blooming Garden',
                'artist' => 'Nadia Visual',
                'resolution' => '3500 x 3500 px',
                'price' => 180000,
                'image' => 'blooming-garden.png',
                'software_used' => 'Procreate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ocean of Dreams',
                'artist' => 'Raka Digital',
                'resolution' => '5000 x 3200 px',
                'price' => 320000,
                'image' => 'ocean-dreams.png',
                'software_used' => 'Adobe Illustrator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Golden Horizon',
                'artist' => 'Aini Art Studio',
                'resolution' => '4000 x 4000 px',
                'price' => 275000,
                'image' => 'golden-horizon.png',
                'software_used' => 'Clip Studio Paint',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Abstract Emotions',
                'artist' => 'Mira Canvas',
                'resolution' => '3000 x 4000 px',
                'price' => 210000,
                'image' => 'abstract-emotions.png',
                'software_used' => 'Adobe Photoshop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Purple Universe',
                'artist' => 'Nadia Visual',
                'resolution' => '4500 x 3000 px',
                'price' => 350000,
                'image' => 'purple-universe.png',
                'software_used' => 'Procreate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
