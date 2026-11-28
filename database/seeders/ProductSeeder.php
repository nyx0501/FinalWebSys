<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Instant Coffee 3-in-1 (10 sachets)', 'price' => 65.00, 'stock_quantity' => 40],
            ['name' => 'Cup Noodles Spicy Beef', 'price' => 32.50, 'stock_quantity' => 60],
            ['name' => 'Bottled Water 500ml', 'price' => 15.00, 'stock_quantity' => 120],
            ['name' => 'Canned Sardines in Tomato Sauce', 'price' => 24.75, 'stock_quantity' => 80],
            ['name' => 'Jasmine Rice 1kg', 'price' => 58.00, 'stock_quantity' => 50],
            ['name' => 'Cooking Oil 1L', 'price' => 98.00, 'stock_quantity' => 25],
            ['name' => 'Laundry Detergent Bar', 'price' => 18.00, 'stock_quantity' => 70],
            ['name' => 'Chocolate Wafer Bar', 'price' => 12.00, 'stock_quantity' => 4],
            ['name' => 'Soy Sauce 385ml', 'price' => 22.00, 'stock_quantity' => 35],
            ['name' => 'Notebook, 80 leaves', 'price' => 45.00, 'stock_quantity' => 30],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}