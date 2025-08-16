<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'id' => 'a1d8f0c6-1',
                'name' => 'Lumière Candle',
                'image_url' => 'https://picsum.photos/seed/candle/600/400',
                'description' => 'Hand-poured soy candle with subtle vanilla.',
                'price' => 1999,
            ],
            [
                'id' => 'a1d8f0c6-2',
                'name' => 'Sparkle Lamp',
                'image_url' => 'https://picsum.photos/seed/lamp/600/400',
                'description' => 'Minimal desk lamp with warm glow.',
                'price' => 4499,
            ],
            [
                'id' => 'a1d8f0c6-3',
                'name' => 'Aurora Mug',
                'image_url' => 'https://picsum.photos/seed/mug/600/400',
                'description' => 'Ceramic mug, matte finish.',
                'price' => 1299,
            ],
        ];

        foreach ($products as $p) Product::updateOrCreate(['id'=>$p['id']], $p);
    }
}
