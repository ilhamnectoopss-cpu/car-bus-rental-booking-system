<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    protected $fillable = [
        'origin',
        'destination',
        'pickup_location',
        'dropoff_location',
        'distance_km',
        'estimated_minutes',
        'ticket_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'decimal:2',
            'estimated_minutes' => 'integer',
            'ticket_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'route_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'route_id');
    }
}
