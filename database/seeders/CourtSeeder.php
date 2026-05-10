<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $courts = [
        [
            'name' => 'Emerald Court',
            'type' => 'indoor premium',
            'price' => 250000,
            'rating' => 4.9,
            'description' => 'Indoor · Panoramic Deck',
            'image_class' => 'img-emerald',
            'grid_class' => 'card-featured'
        ],
        [
            'name' => 'Gold Court',
            'type' => 'outdoor',
            'price' => 180000,
            'rating' => 4.8,
            'description' => 'Outdoor · Panoramic',
            'image_class' => 'img-gold',
            'grid_class' => 'card-sm-top'
        ],
        [
            'name' => 'Deluxe Court',
            'type' => 'premium indoor',
            'price' => 300000,
            'rating' => 5.0,
            'description' => 'WPT-standard glass walls',
            'image_class' => 'img-deluxe',
            'grid_class' => 'card-sm-bot'
        ],
        [
            'name' => 'Diamond Court',
            'type' => 'indoor premium',
            'price' => 210000,
            'rating' => 4.7,
            'description' => 'Indoor · Minimal List',
            'image_class' => 'img-diamond',
            'grid_class' => 'card-wide'
        ],
        [
            'name' => 'Panorama Court',
            'type' => 'outdoor panoramic',
            'price' => 220000,
            'rating' => 4.9,
            'description' => 'Outdoor · Sky Deck',
            'image_class' => 'img-panorama',
            'grid_class' => 'card-highlight'
        ],
        [
            'name' => 'Silver Court',
            'type' => 'outdoor',
            'price' => 150000,
            'rating' => 4.6,
            'description' => 'Outdoor · Shaded',
            'image_class' => 'img-silver',
            'grid_class' => 'card-half-l'
        ],
        [
            'name' => 'Copper Court',
            'type' => 'indoor',
            'price' => 170000,
            'rating' => 4.5,
            'description' => 'Indoor · Warm Lit',
            'image_class' => 'img-copper', // Kita beri nama img-copper sesuai style-nya
            'grid_class' => 'card-half-r'
        ],
    ];

    foreach ($courts as $court) {
        \App\Models\Court::create($court);
    }
}
}
