<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Seat;
use App\Models\Session;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AnalyticsTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Generating analytics test data...');

        // Get existing data
        $games = Game::all();
        $seats = Seat::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();

        if ($games->isEmpty() || $seats->isEmpty()) {
            $this->command->error('Please run GameSeeder and SeatSeeder first!');

            return;
        }

        // Clear existing sessions and purchases (optional - comment out if you want to keep existing data)
        // Session::where('status', 'completed')->delete();
        // Purchase::truncate();

        $today = Carbon::today();
        $sessionsCreated = 0;
        $purchasesCreated = 0;

        // Generate sessions for the last 13 months (for monthly trends)
        for ($monthOffset = 12; $monthOffset >= 0; $monthOffset--) {
            $monthDate = $today->copy()->subMonths($monthOffset);
            $startOfMonth = $monthDate->copy()->startOfMonth();
            $endOfMonth = $monthDate->copy()->endOfMonth();

            // Generate sessions throughout the month
            $daysInMonth = $startOfMonth->diffInDays($endOfMonth) + 1;
            $sessionsPerMonth = $monthOffset === 0 ? 50 : rand(20, 80); // More sessions in current month

            for ($i = 0; $i < $sessionsPerMonth; $i++) {
                $randomDay = rand(1, min($daysInMonth, $startOfMonth->copy()->endOfMonth()->day));
                $sessionDate = $startOfMonth->copy()->addDays($randomDay - 1);

                // Skip future dates
                if ($sessionDate->isFuture()) {
                    continue;
                }

                // Random hour between 10:00 and 22:00
                $hour = rand(10, 22);
                $startedAt = $sessionDate->copy()->setTime($hour, rand(0, 59));

                // Random duration between 30 and 120 minutes
                $durationMinutes = rand(30, 120);
                $endedAt = $startedAt->copy()->addMinutes($durationMinutes);

                // Skip if ended in future
                if ($endedAt->isFuture()) {
                    continue;
                }

                $seat = $seats->random();
                $game = $games->random();

                // Calculate game price based on game pricing
                $attributeValue = rand(8, 45);
                $gamePrice = $game->calculatePrice($attributeValue, $seat->seat_type);

                // Calculate final price (with potential discount)
                $discountAmount = 0;
                $hasDiscount = rand(1, 10) <= 2; // 20% chance of discount
                if ($hasDiscount) {
                    $discountAmount = $gamePrice * (rand(5, 20) / 100); // 5-20% discount
                }
                $finalPrice = max(0, $gamePrice - $discountAmount);
                $totalAmount = round($finalPrice, 2);

                // Create session
                $session = Session::create([
                    'seat_id' => $seat->id,
                    'game_id' => $game->id,
                    'game_name' => $game->name,
                    'game_attribute_value' => $attributeValue,
                    'number_of_players' => rand(1, 4),
                    'game_price' => $gamePrice,
                    'final_price' => $finalPrice,
                    'discount_amount' => $discountAmount,
                    'started_at' => $startedAt,
                    'ended_at' => $endedAt,
                    'duration_minutes' => $durationMinutes,
                    'setup_time_minutes' => rand(2, 5),
                    'pure_game_time_minutes' => $durationMinutes - rand(2, 5),
                    'game_started_at' => $startedAt->copy()->addMinutes(rand(2, 5)),
                    'game_ended_at' => $endedAt->copy()->subMinutes(rand(2, 5)),
                    'hourly_rate' => $seat->hourly_rate,
                    'total_amount' => $totalAmount,
                    'status' => 'completed',
                    'notes' => null,
                ]);

                $sessionsCreated++;

                // Create purchases for some sessions (60% chance)
                if ($products->isNotEmpty() && rand(1, 10) <= 6) {
                    $numPurchases = rand(1, 3);
                    for ($p = 0; $p < $numPurchases; $p++) {
                        $product = $products->random();
                        $quantity = rand(1, 3);
                        $totalPurchaseAmount = $product->price * $quantity;

                        Purchase::create([
                            'product_id' => $product->id,
                            'session_id' => $session->id,
                            'seat_id' => $seat->id,
                            'quantity' => $quantity,
                            'unit_price' => $product->price,
                            'total_amount' => $totalPurchaseAmount,
                            'type' => 'session_attached',
                            'notes' => null,
                            'purchased_at' => $startedAt->copy()->addMinutes(rand(10, $durationMinutes - 10)),
                        ]);

                        $purchasesCreated++;
                    }
                }
            }

            $this->command->info("Generated {$sessionsPerMonth} sessions for {$monthDate->format('F Y')}");
        }

        // Generate some standalone purchases
        $standalonePurchases = rand(30, 60);
        for ($i = 0; $i < $standalonePurchases; $i++) {
            $purchaseDate = $today->copy()->subDays(rand(0, 90))
                ->setTime(rand(10, 22), rand(0, 59));

            if ($purchaseDate->isFuture()) {
                continue;
            }

            $product = $products->random();
            $seat = $seats->random();
            $quantity = rand(1, 2);
            $totalPurchaseAmount = $product->price * $quantity;

            Purchase::create([
                'product_id' => $product->id,
                'session_id' => null,
                'seat_id' => $seat->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'total_amount' => $totalPurchaseAmount,
                'type' => 'standalone',
                'notes' => null,
                'purchased_at' => $purchaseDate,
            ]);

            $purchasesCreated++;
        }

        // Generate some sessions for today (for hourly revenue chart)
        $todaySessions = rand(5, 15);
        for ($i = 0; $i < $todaySessions; $i++) {
            $hour = rand(10, 21);
            $startedAt = $today->copy()->setTime($hour, rand(0, 59));
            $durationMinutes = rand(30, 90);
            $endedAt = $startedAt->copy()->addMinutes($durationMinutes);

            // Only create if ended in the past
            if ($endedAt->isPast()) {
                $seat = $seats->random();
                $game = $games->random();
                $attributeValue = rand(8, 45);
                $gamePrice = $game->calculatePrice($attributeValue, $seat->seat_type);
                $totalAmount = round($gamePrice, 2);

                Session::create([
                    'seat_id' => $seat->id,
                    'game_id' => $game->id,
                    'game_name' => $game->name,
                    'game_attribute_value' => $attributeValue,
                    'number_of_players' => rand(1, 4),
                    'game_price' => $gamePrice,
                    'final_price' => $gamePrice,
                    'discount_amount' => 0,
                    'started_at' => $startedAt,
                    'ended_at' => $endedAt,
                    'duration_minutes' => $durationMinutes,
                    'setup_time_minutes' => rand(2, 5),
                    'pure_game_time_minutes' => $durationMinutes - rand(2, 5),
                    'game_started_at' => $startedAt->copy()->addMinutes(rand(2, 5)),
                    'game_ended_at' => $endedAt->copy()->subMinutes(rand(2, 5)),
                    'hourly_rate' => $seat->hourly_rate,
                    'total_amount' => $totalAmount,
                    'status' => 'completed',
                    'notes' => null,
                ]);

                $sessionsCreated++;
            }
        }

        $this->command->info("✅ Created {$sessionsCreated} completed sessions");
        $this->command->info("✅ Created {$purchasesCreated} purchases");
        $this->command->info('Analytics test data generation completed!');
    }
}
