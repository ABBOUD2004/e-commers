<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
   public function run(): void {
    $categories = [
        ['name' => 'Phones', 'icon' => 'fas fa-mobile-alt'],
        ['name' => 'Smart Watches', 'icon' => 'fas fa-clock'],
        ['name' => 'Cameras', 'icon' => 'fas fa-camera'],
        ['name' => 'Headphones', 'icon' => 'fas fa-headphones'],
        ['name' => 'Computers', 'icon' => 'fas fa-desktop'],
        ['name' => 'Gaming', 'icon' => 'fas fa-gamepad'],
    ];

    foreach ($categories as $cat) {
        \App\Models\Category::create($cat);
    }

    \App\Models\Product::create([
        'name' => 'Apple iPhone 14 Pro Max 128GB Deep Purple',
        'image' => 'images/iphone.png',
        'price' => 900,
        'old_price' => 1100,
        'category_id' => 1,
    ]);

    \App\Models\Product::create([
        'name' => 'Sony PlayStation 5 Console',
        'image' => 'images/ps5.png',
        'price' => 499,
        'category_id' => 6,
    ]);

    \App\Models\Product::create([
        'name' => 'Apple MacBook Pro 14” M2',
        'image' => 'images/macbook.png',
        'price' => 1999,
        'old_price' => 2200,
        'category_id' => 5,
    ]);

    // زود باقي المنتجات اللي تحبها بنفس الشكل
}

}
