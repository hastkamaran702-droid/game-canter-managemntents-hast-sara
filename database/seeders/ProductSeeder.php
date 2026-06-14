<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Drinks
            ['name' => 'Coca Cola', 'category' => 'drinks', 'price' => 500, 'stock_quantity' => 50, 'description' => 'Classic Coca Cola 330ml'],
            ['name' => 'Pepsi', 'category' => 'drinks', 'price' => 500, 'stock_quantity' => 50, 'description' => 'Pepsi Cola 330ml'],
            ['name' => 'Sprite', 'category' => 'drinks', 'price' => 500, 'stock_quantity' => 30, 'description' => 'Sprite Lemon-Lime 330ml'],
            ['name' => 'Fanta', 'category' => 'drinks', 'price' => 500, 'stock_quantity' => 30, 'description' => 'Fanta Orange 330ml'],
            ['name' => 'Water', 'category' => 'drinks', 'price' => 300, 'stock_quantity' => 100, 'description' => 'Bottled Water 500ml'],
            ['name' => 'Energy Drink', 'category' => 'drinks', 'price' => 1000, 'stock_quantity' => 20, 'description' => 'Red Bull Energy Drink'],
            ['name' => 'Coffee', 'category' => 'drinks', 'price' => 800, 'stock_quantity' => 25, 'description' => 'Hot Coffee'],
            ['name' => 'Tea', 'category' => 'drinks', 'price' => 600, 'stock_quantity' => 25, 'description' => 'Hot Tea'],
            // Snacks
            ['name' => 'Potato Chips', 'category' => 'snacks', 'price' => 400, 'stock_quantity' => 40, 'description' => 'Crispy Potato Chips'],
            ['name' => 'Popcorn', 'category' => 'snacks', 'price' => 300, 'stock_quantity' => 30, 'description' => 'Buttered Popcorn'],
            ['name' => 'Chocolate Bar', 'category' => 'snacks', 'price' => 600, 'stock_quantity' => 35, 'description' => 'Milk Chocolate Bar'],
            ['name' => 'Cookies', 'category' => 'snacks', 'price' => 500, 'stock_quantity' => 25, 'description' => 'Chocolate Cookies'],
            ['name' => 'Nuts', 'category' => 'snacks', 'price' => 800, 'stock_quantity' => 20, 'description' => 'Mixed Nuts'],
            ['name' => 'Candy', 'category' => 'snacks', 'price' => 200, 'stock_quantity' => 50, 'description' => 'Assorted Candy'],
            // Food
            ['name' => 'Sandwich', 'category' => 'food', 'price' => 1500, 'stock_quantity' => 15, 'description' => 'Ham & Cheese Sandwich'],
            ['name' => 'Pizza Slice', 'category' => 'food', 'price' => 2000, 'stock_quantity' => 10, 'description' => 'Cheese Pizza Slice'],
            ['name' => 'Burger', 'category' => 'food', 'price' => 2500, 'stock_quantity' => 8, 'description' => 'Beef Burger'],
            ['name' => 'Hot Dog', 'category' => 'food', 'price' => 1200, 'stock_quantity' => 12, 'description' => 'Hot Dog with Bun'],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create([
                ...$product,
                'cost_price' => $product['cost_price'] ?? ($product['price'] * 0.6), // 60% of selling price as cost
                'min_stock' => $product['min_stock'] ?? 10,
                'is_active' => $product['is_active'] ?? true,
            ]);
        }
    }
}
