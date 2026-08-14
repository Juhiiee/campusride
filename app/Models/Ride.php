<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

class Ride extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_id',
        'pickup_location',
        'destination',
        'travel_date',
        'departure_time',
        'available_seats',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'departure_time' => 'datetime:H:i',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function rideBookings(): HasMany
    {
        return $this->hasMany(RideBooking::class);
    }
}