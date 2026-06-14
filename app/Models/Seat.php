<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seat extends Model
{
    protected $fillable = [
        'name',
        'seat_type',
        'console_id',
        'status',
        'hourly_rate',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function console(): BelongsTo
    {
        return $this->belongsTo(Console::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function games(): BelongsToMany
    {
        return $this
            ->belongsToMany(Game::class, 'game_seat')
            ->withPivot('is_available')
            ->withTimestamps();
    }

    public function availableGames(): BelongsToMany
    {
        return $this
            ->belongsToMany(Game::class, 'game_seat')
            ->wherePivot('is_available', true)
            ->withPivot('is_available')
            ->withTimestamps();
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function activeSession(): HasMany
    {
        return $this->hasMany(Session::class)->where('status', 'active');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->is_active;
    }

    public function isOccupied(): bool
    {
        return $this->status === 'occupied';
    }

    public function isVip(): bool
    {
        return $this->seat_type === 'vip';
    }

    public function isNormal(): bool
    {
        return $this->seat_type === 'normal';
    }

    public function getSeatTypeLabel(): string
    {
        return $this->isVip() ? 'VIP' : 'Normal';
    }

    public function isGameAvailable($gameId): bool
    {
        return $this->games()->where('game_id', $gameId)->wherePivot('is_available', true)->exists();
    }

    public function scopeOrderByNaturalName(Builder $query): Builder
    {
        $driver = DB::connection()->getDriverName();

        return match ($driver) {
            'pgsql' => $query
                ->orderByRaw("CAST(COALESCE(NULLIF(SUBSTRING(name FROM '[0-9]+$'), ''), '999999') AS INTEGER)")
                ->orderBy('name'),
            'mysql' => $query
                ->orderByRaw("CAST(COALESCE(NULLIF(REGEXP_SUBSTR(name, '[0-9]+$'), ''), '999999') AS SIGNED)")
                ->orderBy('name'),
            default => $query
                ->orderByRaw("CASE WHEN name GLOB '*[0-9]' THEN CAST(substr(name, length(name) - length(rtrim(name, '0123456789')) + 1) AS INTEGER) ELSE 999999 END")
                ->orderBy('name'),
        };
    }
}
