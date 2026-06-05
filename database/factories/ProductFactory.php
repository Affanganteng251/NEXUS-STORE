<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $games = ['Mobile Legends', 'Free Fire', 'PUBG Mobile', 'Genshin Impact'];
        $game = $this->faker->randomElement($games);
        $amount = $this->faker->randomElement([86, 172, 257, 343, 514, 600, 1000]);

        return [
            'name'           => $amount . ' Diamond',
            'game'           => $game,
            'diamond_amount' => $amount,
            'price'          => $amount * 150,
            'is_active'      => true,
        ];
    }
}