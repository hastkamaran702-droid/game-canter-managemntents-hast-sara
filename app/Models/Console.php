<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Console extends Model
{
    protected $fillable = [
        'name',
        'type',
        'model',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
}
