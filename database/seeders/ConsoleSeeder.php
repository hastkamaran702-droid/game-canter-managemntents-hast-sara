<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ConsoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $consoles = [
            ['name' => 'PlayStation 5', 'type' => 'PlayStation', 'model' => 'PS5', 'description' => 'Latest PlayStation console with 4K gaming'],
            ['name' => 'PlayStation 4', 'type' => 'PlayStation', 'model' => 'PS4', 'description' => 'Previous generation PlayStation console'],
            ['name' => 'Xbox Series X', 'type' => 'Xbox', 'model' => 'XSX', 'description' => 'Latest Xbox console with 4K gaming'],
            ['name' => 'Xbox One', 'type' => 'Xbox', 'model' => 'X1', 'description' => 'Previous generation Xbox console'],
            ['name' => 'Nintendo Switch', 'type' => 'Nintendo', 'model' => 'NS', 'description' => 'Hybrid gaming console'],
            ['name' => 'Gaming PC', 'type' => 'PC', 'model' => 'PC', 'description' => 'High-end gaming computer'],
        ];

        foreach ($consoles as $console) {
            \App\Models\Console::create([
                ...$console,
                'is_active' => $console['is_active'] ?? true,
            ]);
        }
    }
}
