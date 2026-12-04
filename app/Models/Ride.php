<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ride extends Model
{
    protected $fillable = [
        'driver_id',
        'vehicle_id',
        'origin',
        'destination',
        'origin_latitude',
        'origin_longitude',
        'destination_latitude',
        'destination_longitude',
        'route_geometry',
        'departure_at',
        'started_at',
        'completed_at',
        'seats_offered',
        'total_cost',
        'cost_per_seat',
        'distance_km',
        'cost_per_km',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'total_cost' => 'decimal:2',
            'cost_per_seat' => 'decimal:2',
            'distance_km' => 'decimal:3',
            'cost_per_km' => 'decimal:2',
            'route_geometry' => 'array',
        ];
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(RideParticipantContribution::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function confirmedBookings(): HasMany
    {
        return $this->hasMany(Booking::class)
            ->where('status', 'confirmed');
    }
}
