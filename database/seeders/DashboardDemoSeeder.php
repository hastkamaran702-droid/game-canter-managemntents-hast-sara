<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Product;
use App\Models\Seat;
use App\Models\Session;
use Illuminate\Database\Seeder;

class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        $games = Game::all();
        $seats = Seat::query()
            ->where('is_active', true)
            ->where('status', 'available')
            ->take(3)
            ->get();

        foreach ($seats as $seat) {
            $game = $games->random();
            $attributeValue = rand(8, 45);
            $gamePrice = $game->calculatePrice($attributeValue, $seat->seat_type);

            Session::create([
                'seat_id' => $seat->id,
                'game_id' => $game->id,
                'game_name' => $game->name,
                'game_attribute_value' => $attributeValue,
                'number_of_players' => rand(1, 4),
                'game_price' => $gamePrice,
                'final_price' => $gamePrice,
                'discount_amount' => 0,
                'started_at' => now()->subMinutes(rand(15, 90)),
                'hourly_rate' => $seat->hourly_rate,
                'status' => 'active',
            ]);

            $seat->update(['status' => 'occupied']);
        }

        Product::query()
            ->whereIn('name', ['Burger', 'Pizza Slice', 'Energy Drink'])
            ->update(['stock_quantity' => 3]);

        $this->command->info('Dashboard demo data ready.');
    }
}
