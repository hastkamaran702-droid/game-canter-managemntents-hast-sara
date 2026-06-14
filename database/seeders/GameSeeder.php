<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            [
                'name' => 'FIFA 26',
                'category' => 'sports',
                'pricing_type' => 'halftime',
                'supports_multiplayer' => true,
                'pricing_tiers' => [
                    ['attribute_value' => 8, 'price' => 2000],
                    ['attribute_value' => 12, 'price' => 3000],
                    ['attribute_value' => 20, 'price' => 4000],
                    ['attribute_value' => 30, 'price' => 5000],
                    ['attribute_value' => 45, 'price' => 6000],
                ],
                'description' => 'FIFA 26 - Football simulation game with halftime-based pricing',
            ],
            [
                'name' => 'Call of Duty',
                'category' => 'shooter',
                'pricing_type' => 'gametime',
                'supports_multiplayer' => true,
                'pricing_tiers' => [
                    ['attribute_value' => 15, 'price' => 2500],
                    ['attribute_value' => 30, 'price' => 4000],
                    ['attribute_value' => 45, 'price' => 5500],
                    ['attribute_value' => 60, 'price' => 7000],
                    ['attribute_value' => 90, 'price' => 9000],
                ],
                'description' => 'Call of Duty - First-person shooter with game time pricing',
            ],
            [
                'name' => 'Fortnite',
                'category' => 'battle_royale',
                'pricing_type' => 'rounds',
                'supports_multiplayer' => true,
                'pricing_tiers' => [
                    ['attribute_value' => 1, 'price' => 1500],
                    ['attribute_value' => 2, 'price' => 2500],
                    ['attribute_value' => 3, 'price' => 3500],
                    ['attribute_value' => 5, 'price' => 5000],
                    ['attribute_value' => 10, 'price' => 8000],
                ],
                'description' => 'Fortnite - Battle royale game with rounds-based pricing',
            ],
            [
                'name' => 'Rocket League',
                'category' => 'sports',
                'pricing_type' => 'matches',
                'supports_multiplayer' => true,
                'pricing_tiers' => [
                    ['attribute_value' => 1, 'price' => 2000],
                    ['attribute_value' => 2, 'price' => 3500],
                    ['attribute_value' => 3, 'price' => 5000],
                    ['attribute_value' => 5, 'price' => 7000],
                    ['attribute_value' => 10, 'price' => 12000],
                ],
                'description' => 'Rocket League - Car football with matches-based pricing',
            ],
            [
                'name' => 'Minecraft',
                'category' => 'sandbox',
                'pricing_type' => 'gametime',
                'supports_multiplayer' => true,
                'pricing_tiers' => [
                    ['attribute_value' => 30, 'price' => 2000],
                    ['attribute_value' => 60, 'price' => 3500],
                    ['attribute_value' => 90, 'price' => 5000],
                    ['attribute_value' => 120, 'price' => 6500],
                    ['attribute_value' => 180, 'price' => 9000],
                ],
                'description' => 'Minecraft - Creative sandbox game with time-based pricing',
            ],
            [
                'name' => 'Grand Theft Auto V',
                'category' => 'action',
                'pricing_type' => 'gametime',
                'supports_multiplayer' => false,
                'pricing_tiers' => [
                    ['attribute_value' => 30, 'price' => 3000],
                    ['attribute_value' => 60, 'price' => 5000],
                    ['attribute_value' => 90, 'price' => 7000],
                    ['attribute_value' => 120, 'price' => 9000],
                    ['attribute_value' => 180, 'price' => 12000],
                ],
                'description' => 'GTA V - Open-world action game with time-based pricing (Single Player)',
                'is_active' => true,
            ],
        ];

        foreach ($games as $game) {
            \App\Models\Game::create([
                ...$game,
                'is_active' => $game['is_active'] ?? true,
            ]);
        }
    }
}
