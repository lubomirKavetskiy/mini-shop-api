<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'MacBook Pro',
                'description' => 'Apple laptop',
                'price' => '1999.00',
                'stock' => 10,
            ],
            [
                'name' => 'iPhone',
                'description' => 'Apple smartphone',
                'price' => '999.00',
                'stock' => 20,
            ],
            [
                'name' => 'AirPods Pro',
                'description' => 'Wireless headphones',
                'price' => '249.00',
                'stock' => 30,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}