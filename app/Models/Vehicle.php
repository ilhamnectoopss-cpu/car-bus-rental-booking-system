<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'category_id',
        'type',
        'name',
        'plate_number',
        'capacity',
        'price_per_day',
        'facilities',
        'photo_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'price_per_day' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'vehicle_id');
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class, 'vehicle_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'vehicle_id');
    }
}
