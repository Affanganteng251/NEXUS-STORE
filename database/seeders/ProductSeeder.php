<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
public function run(): void
{
    $products = [
        // Mobile Legends
        ['name' => '86 Diamond',  'game' => 'Mobile Legends', 'diamond_amount' => 86,  'price' => 15000, 'is_active' => true],
        ['name' => '172 Diamond', 'game' => 'Mobile Legends', 'diamond_amount' => 172, 'price' => 29000, 'is_active' => true],
        ['name' => '257 Diamond', 'game' => 'Mobile Legends', 'diamond_amount' => 257, 'price' => 43000, 'is_active' => true],
        ['name' => '514 Diamond', 'game' => 'Mobile Legends', 'diamond_amount' => 514, 'price' => 85000, 'is_active' => true],
        // Free Fire
        ['name' => '100 Diamond', 'game' => 'Free Fire', 'diamond_amount' => 100, 'price' => 14000, 'is_active' => true],
        ['name' => '310 Diamond', 'game' => 'Free Fire', 'diamond_amount' => 310, 'price' => 42000, 'is_active' => true],
        // Genshin Impact
        ['name' => '60 Crystal',  'game' => 'Genshin Impact', 'diamond_amount' => 60,  'price' => 15000, 'is_active' => true],
        ['name' => '300 Crystal', 'game' => 'Genshin Impact', 'diamond_amount' => 300, 'price' => 75000, 'is_active' => true],
        // PUBG Mobile
        ['name' => '60 UC',  'game' => 'PUBG Mobile', 'diamond_amount' => 60,  'price' => 14000, 'is_active' => true],
        ['name' => '325 UC', 'game' => 'PUBG Mobile', 'diamond_amount' => 325, 'price' => 75000, 'is_active' => true],
        ['name' => '660 UC', 'game' => 'PUBG Mobile', 'diamond_amount' => 660, 'price' => 149000, 'is_active' => true],
        // Valorant
        ['name' => '475 VP',  'game' => 'Valorant', 'diamond_amount' => 475,  'price' => 50000,  'is_active' => true],
        ['name' => '1000 VP', 'game' => 'Valorant', 'diamond_amount' => 1000, 'price' => 100000, 'is_active' => true],
        ['name' => '2050 VP', 'game' => 'Valorant', 'diamond_amount' => 2050, 'price' => 200000, 'is_active' => true],
        // Roblox
        ['name' => '400 Robux',  'game' => 'Roblox', 'diamond_amount' => 400,  'price' => 50000,  'is_active' => true],
        ['name' => '800 Robux',  'game' => 'Roblox', 'diamond_amount' => 800,  'price' => 100000, 'is_active' => true],
        ['name' => '1700 Robux', 'game' => 'Roblox', 'diamond_amount' => 1700, 'price' => 200000, 'is_active' => true],
    ];

    foreach ($products as $product) {
        \App\Models\Product::create($product);
    }
}
}