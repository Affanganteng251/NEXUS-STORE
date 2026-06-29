<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Product;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name'           => 'Mobile Legends',
                'developer'      => 'Moonton',
                'image'          => '/images/ml.jpg',
                'item_image'     => '/images/diamondml.png',
                'color_gradient' => 'linear-gradient(135deg,#1a3a5c,#0e2340)',
                'has_server_id'  => true,
                'is_active'      => true,
            ],
            [
                'name'           => 'Free Fire',
                'developer'      => 'Garena',
                'image'          => '/images/ff.png',
                'item_image'     => '/images/diamondff.jpg',
                'color_gradient' => 'linear-gradient(135deg,#3a1a0e,#1e0a00)',
                'has_server_id'  => false,
                'is_active'      => true,
            ],
            [
                'name'           => 'Genshin Impact',
                'developer'      => 'HoYoverse',
                'image'          => '/images/gensin.jpg',
                'item_image'     => '/images/crystal.jpg',
                'color_gradient' => 'linear-gradient(135deg,#1a2a3a,#0a1525)',
                'has_server_id'  => false,
                'is_active'      => true,
            ],
            [
                'name'           => 'PUBG Mobile',
                'developer'      => 'Tencent Games',
                'image'          => '/images/pubg.webp',
                'item_image'     => '/images/ucpubg.jpg',
                'color_gradient' => 'linear-gradient(135deg,#2a2a1a,#141408)',
                'has_server_id'  => false,
                'is_active'      => true,
            ],
            [
                'name'           => 'Valorant',
                'developer'      => 'Riot Games',
                'image'          => '/images/valorant.png',
                'item_image'     => '/images/vpvalo.jpg',
                'color_gradient' => 'linear-gradient(135deg,#3a1a1a,#200a0a)',
                'has_server_id'  => false,
                'is_active'      => true,
            ],
            [
                'name'           => 'Roblox',
                'developer'      => 'Roblox Corporation',
                'image'          => '/images/roblox.jpg',
                'item_image'     => '/images/robux.png',
                'color_gradient' => 'linear-gradient(135deg,#2a1a3a,#14082a)',
                'has_server_id'  => false,
                'is_active'      => true,
            ],
        ];

        foreach ($games as $gameData) {
            $game = Game::firstOrCreate(['name' => $gameData['name']], $gameData);

            // Hubungkan produk yang sudah ada ke game ini
            Product::where('game', $game->name)->update(['game_id' => $game->id]);
        }
    }
}