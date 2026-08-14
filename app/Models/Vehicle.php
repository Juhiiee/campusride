<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Vehicle extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_number',
        'vehicle_model',
        'vehicle_type',
        'seat_capacity',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}