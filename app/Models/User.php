<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // One user has one student profile
    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    // One user can own multiple vehicles
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    // One user can publish multiple rides
    public function rides()
    {
        return $this->hasMany(Ride::class, 'driver_id');
    }

    // One user can request multiple bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'passenger_id');
    }

    // An admin can verify multiple students
    public function verifiedStudents()
    {
        return $this->hasMany(StudentProfile::class, 'verified_by');
    }

    // An admin can have multiple verification review records
    public function verificationReviews(): HasMany
    {
        return $this->hasMany(
            StudentVerificationReview::class,
            'reviewed_by'
        );
    }
}
