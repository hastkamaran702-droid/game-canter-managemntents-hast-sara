<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'product_id',
        'session_id',
        'seat_id',
        'quantity',
        'unit_price',
        'total_amount',
        'type',
        'notes',
        'purchased_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'purchased_at' => 'datetime',
        ];
    }

    public function setSeatIdAttribute($value)
    {
        $this->attributes['seat_id'] = $value === '' ? null : $value;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    public function isStandalone(): bool
    {
        return $this->type === 'standalone';
    }

    public function isSessionAttached(): bool
    {
        return $this->type === 'session_attached';
    }
}
