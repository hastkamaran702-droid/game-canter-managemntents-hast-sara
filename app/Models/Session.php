<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Session extends Model
{
    protected $table = 'game_sessions';

    protected $fillable = [
        'seat_id',
        'game_id',
        'game_name',
        'game_attribute_value',
        'number_of_players',
        'game_price',
        'final_price',
        'discount_amount',
        'started_at',
        'ended_at',
        'duration_minutes',
        'setup_time_minutes',
        'pure_game_time_minutes',
        'game_started_at',
        'game_ended_at',
        'hourly_rate',
        'total_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'game_started_at' => 'datetime',
            'game_ended_at' => 'datetime',
            'hourly_rate' => 'decimal:2',
            'game_price' => 'decimal:2',
            'final_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function calculateDuration(): int
    {
        if (! $this->ended_at) {
            // Session is still active, calculate from start time to now
            return $this->started_at->diffInMinutes(now());
        }

        // Session has ended, calculate from start to end time
        return $this->started_at->diffInMinutes($this->ended_at);
    }

    public function calculatePureGameTime(): int
    {
        // If we have stored pure game time, use it
        if ($this->pure_game_time_minutes > 0) {
            return $this->pure_game_time_minutes;
        }

        // If game has ended, calculate the duration
        if ($this->game_started_at && $this->game_ended_at) {
            return $this->game_ended_at->diffInMinutes($this->game_started_at);
        }

        // If game is still running, calculate current duration
        if ($this->game_started_at && ! $this->game_ended_at) {
            return now()->diffInMinutes($this->game_started_at);
        }

        // If no game time tracking, assume all time is game time (fallback)
        return $this->calculateDuration();
    }

    public function calculateSetupTime(): int
    {
        if ($this->setup_time_minutes > 0) {
            return $this->setup_time_minutes;
        }

        if ($this->game_started_at) {
            return $this->game_started_at->diffInMinutes($this->started_at);
        }

        // Auto-calculate setup time based on game type
        if ($this->game) {
            return $this->getAutoSetupTime();
        }

        // Default setup time for non-game sessions
        return 0;
    }

    public function getAutoSetupTime(): int
    {
        if (! $this->game) {
            return 0;
        }

        // For FIFA and other sports games, use halftime duration as setup time
        if ($this->game->pricing_type === 'matches' || $this->game->name === 'FIFA 26') {
            return 15;  // 15 minutes setup time (half of 30 min halftime)
        }

        // For time-based games like COD, use a percentage of the minimum time
        if ($this->game->pricing_type === 'gametime') {
            $tiers = $this->game->pricing_tiers;
            if ($tiers && count($tiers) > 0) {
                $minTime = min(array_column($tiers, 'attribute_value'));

                return max(5, intval($minTime * 0.1));  // 10% of minimum time, at least 5 minutes
            }
        }

        // For other games, use a reasonable default
        return 10;
    }

    public function calculateTotal(): float
    {
        // For completed sessions, use the stored final_price (discount already applied)
        if ($this->status === 'completed' && $this->final_price) {
            return $this->roundToIQD($this->final_price);
        }

        // Pricing is per game, not time-based
        if ($this->game && $this->game_attribute_value) {
            $gamePrice = $this->calculateGamePrice();

            return $this->roundToIQD($gamePrice);
        }

        // Fallback to seat-based pricing for non-game sessions (time-based)
        $duration = $this->calculateDuration();
        $hours = $duration / 60;

        return $this->roundToIQD($hours * $this->hourly_rate);
    }

    public function calculateRealTimeGamePrice(): float
    {
        if (! $this->game || ! $this->game_attribute_value) {
            return 0;
        }

        // Calculate actual session duration
        $totalDuration = $this->calculateDuration();

        // For real-time games (like COD), calculate based on proportional time usage
        if ($this->game->pricing_type === 'gametime') {
            // Get the base price per time block from the game
            $basePricePerBlock = $this->game->calculatePrice($this->game_attribute_value);

            // Calculate proportional price based on actual time used
            $proportionalPrice = ($totalDuration / $this->game_attribute_value) * $basePricePerBlock;

            // Apply multipliers - always use at least 2 players for pricing
            $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;
            $playerMultiplier = max(2, $this->number_of_players ?? 1);

            return $this->roundToIQD($proportionalPrice * $seatMultiplier * $playerMultiplier);
        }

        // Fallback to seat-based pricing for other real-time games
        $hours = $totalDuration / 60;

        return $this->roundToIQD($hours * $this->hourly_rate);
    }

    public function calculateGamePrice(): float
    {
        if (! $this->game || ! $this->game_attribute_value) {
            return 0;
        }

        // Get the price from the game based on attribute value and seat type
        $seatType = $this->seat->seat_type ?? 'normal';
        $basePrice = $this->game->calculatePrice($this->game_attribute_value, $seatType);

        // Apply player count multiplier - always use at least 2 players for pricing
        $playerMultiplier = max(2, $this->number_of_players ?? 1);

        // For games that can be played multiple times, calculate number of games/rounds/time blocks played
        $totalDuration = $this->calculateDuration();
        $gamesPlayed = 0;

        // For match-based games, calculate based on duration
        // Use exact count only (no rounding up, no +1)
        if ($this->game->pricing_type === 'matches') {
            $matchDuration = 30; // minutes per match
            $gamesPlayed = floor($totalDuration / $matchDuration);
        } elseif ($this->game->pricing_type === 'halftime') {
            // For FIFA and other halftime games
            if ($this->game->name === 'FIFA 26' || str_contains(strtolower($this->game->name ?? ''), 'fifa')) {
                $fifaMatchDuration = $this->game_attribute_value * 2; // 2 halves
                $gamesPlayed = floor($totalDuration / $fifaMatchDuration);
            } else {
                // Other halftime games
                $matchDuration = $this->game_attribute_value;
                $gamesPlayed = floor($totalDuration / $matchDuration);
            }
        } elseif ($this->game->pricing_type === 'gametime') {
            // For time-based games (like COD), calculate based on time blocks used
            // Use floor to match the displayed sessions count (no rounding up, no +1)
            $timeBlocks = $totalDuration / $this->game_attribute_value;
            $gamesPlayed = floor($timeBlocks); // Use floor to match displayed sessions exactly
        } elseif ($this->game->pricing_type === 'rounds') {
            // For round-based games, game_attribute_value represents rounds selected
            // Calculate actual rounds played based on duration if needed
            // For now, use the selected attribute value as rounds played
            $gamesPlayed = $this->game_attribute_value;
        }

        return $basePrice * $playerMultiplier * $gamesPlayed;
    }

    public function calculateDynamicGamePrice(): float
    {
        if (! $this->game || ! $this->game_attribute_value) {
            return 0;
        }

        // Calculate actual session duration
        $totalDuration = $this->calculateDuration();

        // For match-based games
        if ($this->game->pricing_type === 'matches') {
            // Match duration is typically 30 minutes (2 halves of 15 minutes each)
            $matchDuration = 30;  // minutes per match
            $matchesPlayed = floor($totalDuration / $matchDuration);

            // Get base price per match from the game
            $basePricePerMatch = $this->game->calculatePrice($this->game_attribute_value);

            // Apply multipliers - always use at least 2 players for pricing
            $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;
            $playerMultiplier = max(2, $this->number_of_players ?? 1);

            return $this->roundToIQD($basePricePerMatch * $matchesPlayed * $seatMultiplier * $playerMultiplier);
        }

        // For FIFA 26 - use actual game settings timing
        if ($this->game->name === 'FIFA 26' || ($this->game->pricing_type === 'halftime' && str_contains(strtolower($this->game->name), 'fifa'))) {
            // FIFA 26 match duration: game_attribute_value represents minutes per halftime
            // Complete match = 2 halves, so multiply by 2
            $fifaMatchDuration = $this->game_attribute_value * 2;  // minutes per complete FIFA match
            $matchesPlayed = floor($totalDuration / $fifaMatchDuration);

            // If no complete matches have been played yet, fall back to seat-based pricing
            if ($matchesPlayed == 0) {
                $hours = $totalDuration / 60;

                return $this->roundToIQD($hours * $this->hourly_rate);
            }

            // Use the game's base price per match (from pricing tiers)
            $basePricePerMatch = $this->game->calculatePrice($this->game_attribute_value);
            $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;
            $playerMultiplier = max(2, $this->number_of_players ?? 1);

            return $this->roundToIQD($basePricePerMatch * $matchesPlayed * $seatMultiplier * $playerMultiplier);
        }

        // For other halftime-based games (non-FIFA)
        if ($this->game->pricing_type === 'halftime') {
            $matchDuration = $this->game_attribute_value;  // e.g., 8 minutes per match
            $matchesPlayed = floor($totalDuration / $matchDuration);

            // If no complete matches have been played yet, fall back to seat-based pricing
            if ($matchesPlayed == 0) {
                $hours = $totalDuration / 60;

                return $this->roundToIQD($hours * $this->hourly_rate);
            }

            $basePricePerMatch = $this->game->calculatePrice($this->game_attribute_value);
            $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;
            $playerMultiplier = max(2, $this->number_of_players ?? 1);

            return $this->roundToIQD($basePricePerMatch * $matchesPlayed * $seatMultiplier * $playerMultiplier);
        }

        // Fallback to seat-based pricing for other dynamic games
        $hours = $totalDuration / 60;

        return $this->roundToIQD($hours * $this->hourly_rate);
    }

    public function calculateSeatPrice(): float
    {
        // For game-based pricing, seat price is based on pure game time only (setup time is free)
        if ($this->game && $this->game_attribute_value) {
            $pureGameTime = $this->calculatePureGameTime();
            $hours = $pureGameTime / 60;
        } else {
            // For non-game sessions, use total duration
            $duration = $this->calculateDuration();
            $hours = $duration / 60;
        }

        return $this->roundToIQD($hours * $this->hourly_rate);
    }

    public function calculateFinalPrice(): float
    {
        // Pricing is per game only, not seat-based
        return $this->calculateGamePrice();
    }

    public function startGame(): void
    {
        if (! $this->game_started_at) {
            $this->game_started_at = now();
            // Auto-calculate and set setup time
            $this->setup_time_minutes = $this->getAutoSetupTime();
            $this->save();
        }
    }

    public function endGame(): void
    {
        if ($this->game_started_at && ! $this->game_ended_at) {
            $this->game_ended_at = now();
            // Calculate pure game time (actual game duration)
            $this->pure_game_time_minutes = $this->game_ended_at->diffInMinutes($this->game_started_at);
            $this->save();
        }
    }

    public function endSession(?float $discountAmount = null): void
    {
        $this->ended_at = now();
        $this->duration_minutes = $this->calculateDuration();

        // End game if it's still running
        if ($this->game_started_at && ! $this->game_ended_at) {
            $this->endGame();
        }

        // Calculate prices (per game, not time-based)
        $this->game_price = $this->calculateGamePrice();
        $this->final_price = $this->calculateFinalPrice();

        // Apply discount if provided
        if ($discountAmount !== null && $discountAmount > 0) {
            $this->discount_amount = $discountAmount;
            $this->final_price = max(0, $this->final_price - $discountAmount);
        } else {
            $this->discount_amount = 0;
        }

        $this->total_amount = $this->roundToIQD($this->final_price);

        $this->status = 'completed';
        $this->save();

        // Update seat status
        $this->seat->update(['status' => 'available']);
    }

    public function getMatchesPlayed(): int
    {
        if (! $this->game) {
            return 0;
        }

        $totalDuration = $this->calculateDuration();

        // For match-based games
        if ($this->game->pricing_type === 'matches') {
            $matchDuration = 30;  // minutes per match

            // Calculate approximate matches based on pure math time
            return floor($totalDuration / $matchDuration);
        }

        // For FIFA 26 - use actual game settings timing
        if ($this->game->name === 'FIFA 26' || ($this->game->pricing_type === 'halftime' && str_contains(strtolower($this->game->name), 'fifa'))) {
            // FIFA 26 match duration: game_attribute_value represents minutes per halftime
            // Complete match = 2 halves, so multiply by 2
            $fifaMatchDuration = $this->game_attribute_value * 2;

            // Calculate approximate matches based on pure math time
            return floor($totalDuration / $fifaMatchDuration);
        }

        // For other halftime-based games (non-FIFA)
        if ($this->game->pricing_type === 'halftime') {
            $matchDuration = $this->game_attribute_value;

            // Calculate approximate matches based on pure math time
            return floor($totalDuration / $matchDuration);
        }

        return 1;  // Default to 1 for other game types
    }

    public function getSessionSummary(): array
    {
        $duration = $this->calculateDuration();
        $matchesPlayed = $this->getMatchesPlayed();
        $totalPrice = $this->calculateTotal();

        return [
            'duration_minutes' => $duration,
            'duration_hours' => round($duration / 60, 1),
            'matches_played' => $matchesPlayed,
            'total_price' => $totalPrice,
            'price_per_match' => $matchesPlayed > 0 ? round($totalPrice / $matchesPlayed, 2) : 0,
        ];
    }

    public function getFormattedDuration(): string
    {
        $minutes = $this->calculateDuration();

        if ($minutes < 60) {
            return $minutes.'m';
        }

        $hours = intval($minutes / 60);
        $remainingMinutes = $minutes % 60;

        if ($remainingMinutes === 0) {
            return $hours.'h';
        }

        return $hours.'h '.$remainingMinutes.'m';
    }

    public function getTimeBlocksUsed(): float
    {
        if (! $this->game || $this->game->pricing_type !== 'gametime') {
            return 0;
        }

        $totalDuration = $this->calculateDuration();

        return round($totalDuration / $this->game_attribute_value, 2);
    }

    public function getPricePerTimeBlock(): float
    {
        if (! $this->game || $this->game->pricing_type !== 'gametime') {
            return 0;
        }

        return $this->game->calculatePrice($this->game_attribute_value);
    }

    public function roundToIQD(float $price): int
    {
        // Round to nearest 250 IQD (common Iraqi Dinar denomination)
        return round($price / 250) * 250;
    }

    public function getActualTotal(): float
    {
        // Get the actual calculated price before IQD rounding
        // Pricing is per game, not time-based
        if ($this->game && $this->game_attribute_value) {
            return $this->calculateGamePrice();
        }

        // Fallback to seat-based pricing for non-game sessions (time-based)
        $duration = $this->calculateDuration();
        $hours = $duration / 60;

        return $hours * $this->hourly_rate;
    }

    private function calculateDynamicGamePriceActual(): float
    {
        if (! $this->game || ! $this->game_attribute_value) {
            return 0;
        }

        $totalDuration = $this->calculateDuration();

        // For match-based games
        if ($this->game->pricing_type === 'matches') {
            $matchDuration = 30;
            $matchesPlayed = floor($totalDuration / $matchDuration);
            $basePricePerMatch = $this->game->calculatePrice($this->game_attribute_value);
            $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;
            $playerMultiplier = max(2, $this->number_of_players ?? 1);

            return $basePricePerMatch * $matchesPlayed * $seatMultiplier * $playerMultiplier;
        }

        // For FIFA 26 - use actual game settings timing
        if ($this->game->name === 'FIFA 26' || ($this->game->pricing_type === 'halftime' && str_contains(strtolower($this->game->name), 'fifa'))) {
            $fifaMatchDuration = $this->game_attribute_value * 2;
            $matchesPlayed = floor($totalDuration / $fifaMatchDuration);
            $basePricePerMatch = $this->game->calculatePrice($this->game_attribute_value);
            $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;
            $playerMultiplier = max(2, $this->number_of_players ?? 1);

            return $basePricePerMatch * $matchesPlayed * $seatMultiplier * $playerMultiplier;
        }

        // For other halftime-based games (non-FIFA)
        if ($this->game->pricing_type === 'halftime') {
            $matchDuration = $this->game_attribute_value;
            $matchesPlayed = floor($totalDuration / $matchDuration);
            $basePricePerMatch = $this->game->calculatePrice($this->game_attribute_value);
            $seatMultiplier = $this->seat->isVip() ? 2.0 : 1.0;
            $playerMultiplier = max(2, $this->number_of_players ?? 1);

            return $basePricePerMatch * $matchesPlayed * $seatMultiplier * $playerMultiplier;
        }

        $hours = $totalDuration / 60;

        return $hours * $this->hourly_rate;
    }
}
