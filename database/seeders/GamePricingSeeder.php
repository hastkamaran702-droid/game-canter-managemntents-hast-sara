<?php

namespace Database\Seeders;

use App\Models\Console;
use App\Models\Game;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class GamePricingSeeder extends Seeder
{
    public function run(): void
    {
        // Create FIFA 26 game with match-based pricing
        $fifa26 = Game::create([
            'name' => 'FIFA 26',
            'category' => 'Sports',
            'pricing_type' => 'matches',
            'supports_multiplayer' => true,
            'pricing_tiers' => [
                [
                    'attribute_value' => 1,
                    'price' => 500,  // 500 IQD per match for normal seats
                    'description' => '1 Match',
                ],
                [
                    'attribute_value' => 2,
                    'price' => 900,  // 900 IQD for 2 matches
                    'description' => '2 Matches',
                ],
                [
                    'attribute_value' => 3,
                    'price' => 1200,  // 1200 IQD for 3 matches
                    'description' => '3 Matches',
                ],
                [
                    'attribute_value' => 5,
                    'price' => 1800,  // 1800 IQD for 5 matches
                    'description' => '5 Matches',
                ],
            ],
            'description' => 'Latest FIFA football simulation game',
            'is_active' => true,
        ]);

        // Create Call of Duty game with time-based pricing
        $cod = Game::create([
            'name' => 'Call of Duty: Modern Warfare',
            'category' => 'FPS',
            'pricing_type' => 'gametime',
            'supports_multiplayer' => true,
            'pricing_tiers' => [
                [
                    'attribute_value' => 30,
                    'price' => 400,  // 400 IQD for 30 minutes
                    'description' => '30 Minutes',
                ],
                [
                    'attribute_value' => 60,
                    'price' => 700,  // 700 IQD for 60 minutes
                    'description' => '1 Hour',
                ],
                [
                    'attribute_value' => 90,
                    'price' => 1000,  // 1000 IQD for 90 minutes
                    'description' => '1.5 Hours',
                ],
                [
                    'attribute_value' => 120,
                    'price' => 1300,  // 1300 IQD for 120 minutes
                    'description' => '2 Hours',
                ],
            ],
            'description' => 'Intense first-person shooter game',
            'is_active' => true,
        ]);

        // Get or create PlayStation console
        $playstation = Console::firstOrCreate(
            ['name' => 'PlayStation 5'],
            ['description' => 'Sony PlayStation 5 gaming console']
        );

        // Create normal seats (3000 IQD/hour)
        for ($i = 1; $i <= 8; $i++) {
            Seat::create([
                'name' => "TV {$i}",
                'seat_type' => 'normal',
                'console_id' => $playstation->id,
                'status' => 'available',
                'hourly_rate' => 3000,  // 3000 IQD per hour
                'is_active' => true,
            ]);
        }

        // Create VIP seats (6000 IQD/hour)
        for ($i = 9; $i <= 11; $i++) {
            Seat::create([
                'name' => "VIP TV {$i}",
                'seat_type' => 'vip',
                'console_id' => $playstation->id,
                'status' => 'available',
                'hourly_rate' => 6000,  // 6000 IQD per hour
                'is_active' => true,
            ]);
        }

        // Associate games with all seats (only if not already associated)
        $seats = Seat::all();
        $games = Game::all();

        foreach ($seats as $seat) {
            foreach ($games as $game) {
                if (! $seat->games()->where('game_id', $game->id)->exists()) {
                    $seat->games()->attach($game->id, ['is_available' => true]);
                }
            }
        }
    }
}
