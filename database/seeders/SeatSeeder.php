<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SeatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $consoles = \App\Models\Console::all();

        if ($consoles->isEmpty()) {
            $this->command->warn('No consoles found. Please run ConsoleSeeder first.');

            return;
        }

        $seats = [
            ['name' => 'TV 1', 'console_name' => 'PlayStation 5', 'seat_type' => 'normal', 'hourly_rate' => 2000, 'notes' => 'PS5 with 4K TV'],
            ['name' => 'TV 2', 'console_name' => 'PlayStation 5', 'seat_type' => 'normal', 'hourly_rate' => 2000, 'notes' => 'PS5 with 4K TV'],
            ['name' => 'TV 3', 'console_name' => 'PlayStation 4', 'seat_type' => 'normal', 'hourly_rate' => 1500, 'notes' => 'PS4 Standard'],
            ['name' => 'TV 4', 'console_name' => 'PlayStation 4', 'seat_type' => 'normal', 'hourly_rate' => 1500, 'notes' => 'PS4 Standard'],
            ['name' => 'TV 5', 'console_name' => 'Xbox Series X', 'seat_type' => 'normal', 'hourly_rate' => 2000, 'notes' => 'Xbox Series X'],
            ['name' => 'TV 6', 'console_name' => 'Xbox Series X', 'seat_type' => 'normal', 'hourly_rate' => 2000, 'notes' => 'Xbox Series X'],
            ['name' => 'TV 7', 'console_name' => 'Xbox One', 'seat_type' => 'normal', 'hourly_rate' => 1500, 'notes' => 'Xbox One'],
            ['name' => 'TV 8', 'console_name' => 'Xbox One', 'seat_type' => 'normal', 'hourly_rate' => 1500, 'notes' => 'Xbox One'],
            ['name' => 'TV 9', 'console_name' => 'Nintendo Switch', 'seat_type' => 'normal', 'hourly_rate' => 1000, 'notes' => 'Nintendo Switch'],
            ['name' => 'TV 10', 'console_name' => 'Nintendo Switch', 'seat_type' => 'normal', 'hourly_rate' => 1000, 'notes' => 'Nintendo Switch'],
            ['name' => 'VIP TV 11', 'console_name' => 'Gaming PC', 'seat_type' => 'vip', 'hourly_rate' => 3000, 'notes' => 'High-end PC Gaming'],
        ];

        foreach ($seats as $seat) {
            $consoleName = $seat['console_name'];
            unset($seat['console_name']);

            $console = $consoles->firstWhere('name', $consoleName);
            if (! $console) {
                $this->command->warn("Console '{$consoleName}' not found for seat '{$seat['name']}'. Skipping.");

                continue;
            }

            \App\Models\Seat::create([
                ...$seat,
                'console_id' => $console->id,
                'status' => $seat['status'] ?? 'available',
                'is_active' => $seat['is_active'] ?? true,
            ]);
        }
    }
}
