<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'name',
        'category',
        'pricing_type',
        'supports_multiplayer',
        'pricing_tiers',
        'description',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'pricing_tiers' => 'array',
            'supports_multiplayer' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function seats(): BelongsToMany
    {
        return $this
            ->belongsToMany(Seat::class, 'game_seat')
            ->withPivot('is_available')
            ->withTimestamps();
    }

    public function availableSeats(): BelongsToMany
    {
        return $this
            ->belongsToMany(Seat::class, 'game_seat')
            ->wherePivot('is_available', true)
            ->withPivot('is_available')
            ->withTimestamps();
    }

    public function calculatePrice(int $attributeValue, string $seatType = 'normal'): float
    {
        $tiers = $this->pricing_tiers;

        if (! $tiers || ! is_array($tiers)) {
            return 0;
        }

        // Sort tiers by attribute value (ascending)
        usort($tiers, function ($a, $b) {
            return $a['attribute_value'] <=> $b['attribute_value'];
        });

        // Find the appropriate tier
        $selectedTier = null;
        foreach ($tiers as $tier) {
            if ($attributeValue >= $tier['attribute_value']) {
                $selectedTier = $tier;
            } else {
                break;
            }
        }

        if (! $selectedTier) {
            return 0;
        }

        // Return price based on seat type
        // Support both old format (single 'price') and new format (normal_price/vip_price)
        if (isset($selectedTier['normal_price']) && isset($selectedTier['vip_price'])) {
            return $seatType === 'vip' ? $selectedTier['vip_price'] : $selectedTier['normal_price'];
        }

        // Fallback to old format for backward compatibility
        $basePrice = $selectedTier['price'] ?? 0;

        // Apply VIP multiplier only if using old format
        if ($seatType === 'vip') {
            return $basePrice * 2.0;
        }

        return $basePrice;
    }

    public function getPricingTypeLabel(): string
    {
        return match ($this->pricing_type) {
            'halftime' => 'Half Time (minutes)',
            'gametime' => 'Game Time (minutes)',
            'rounds' => 'Rounds',
            'matches' => 'Matches',
            'default' => 'Time (minutes)',
            default => ucfirst($this->pricing_type),
        };
    }

    public function getAttributeUnit(): string
    {
        return match ($this->pricing_type) {
            'halftime' => 'minutes',
            'gametime' => 'minutes',
            'rounds' => 'rounds',
            'matches' => 'matches',
            'default' => 'minutes',
            default => 'units',
        };
    }
}
