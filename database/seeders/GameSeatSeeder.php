<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class GameSeatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = Game::all();
        $seats = Seat::all();

        // By default, make all games available on all seats
        foreach ($games as $game) {
            foreach ($seats as $seat) {
                // Check if relationship already exists
                if (! $game->seats()->where('seat_id', $seat->id)->exists()) {
                    $game->seats()->attach($seat->id, [
                        'is_available' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
