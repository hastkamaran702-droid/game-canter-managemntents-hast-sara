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
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@gamecenter.com',
        ]);

        // Seed game center data
        $this->call([
            SettingSeeder::class,
            ConsoleSeeder::class,
            SeatSeeder::class,
            ProductSeeder::class,
            GameSeeder::class,
            GameSeatSeeder::class,
        ]);
    }
}
