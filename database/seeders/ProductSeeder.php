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
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest Apple iPhone with A17 Pro chip and amazing camera.',
                'price' => 999.99,
                'image' => 'https://placehold.co/400x300/4F46E5/ffffff?text=iPhone+15'
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'Lightweight laptop with superfast M2 chip for professionals.',
                'price' => 1199.50,
                'image' => 'https://placehold.co/400x300/9333EA/ffffff?text=MacBook+Air'
            ],
            [
                'name' => 'Sony Headphones',
                'description' => 'Noise cancelling over-ear headphones with premium bass.',
                'price' => 299.00,
                'image' => 'https://placehold.co/400x300/F59E0B/ffffff?text=Headphones'
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Fitness and health tracker smartwatch with heart rate monitor.',
                'price' => 399.00,
                'image' => 'https://placehold.co/400x300/10B981/ffffff?text=Smart+Watch'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
