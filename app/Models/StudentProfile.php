<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentProfile extends Model
{
    protected $fillable = [
    'user_id',
    'enrollment_number',
    'department',
    'program',
    'verification_status',
    'proof_document_path',
    'verified_by',
    'verified_at',
    'resubmission_message',
];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    // Student profile belongs to one user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Administrator who made the latest verification decision
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Complete verification review history
    public function verificationReviews(): HasMany
    {
        return $this->hasMany(StudentVerificationReview::class);
    }
}
