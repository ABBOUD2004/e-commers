<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder {
    public function run(): void {
        Product::create([
            'name' => 'Wireless Headphones',
            'image' => 'images/headphones.jpg',
            'price' => 120.00,
            'old_price' => 150.00
        ]);

        Product::create([
            'name' => 'Smart Watch',
            'image' => 'images/smartwatch.jpg',
            'price' => 95.00,
            'old_price' => 110.00
        ]);

        Product::create([
            'name' => 'Bluetooth Speaker',
            'image' => 'images/speaker.jpg',
            'price' => 70.00,
            'old_price' => 90.00
        ]);
    }
}
