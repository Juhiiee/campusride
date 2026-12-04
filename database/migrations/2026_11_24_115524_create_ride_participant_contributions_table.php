<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ride_participant_contributions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ride_id')
                ->constrained('rides')
                ->restrictOnDelete();

            $table->foreignId('booking_id')
                ->nullable()
                ->constrained('bookings')
                ->restrictOnDelete();

            $table->foreignId('participant_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('participant_role', 20);

            $table->unsignedSmallInteger('places_count');

            // Store money in paise to avoid floating-point errors.
            $table->unsignedBigInteger('amount_paise');

            // Each recalculation creates a new allocation version.
            $table->unsignedInteger('calculation_version');

            $table->string('status', 20)->default('current');

            $table->timestamps();

            $table->unique(
                ['ride_id', 'participant_id', 'calculation_version'],
                'ride_participant_version_unique'
            );

            $table->index(
                ['ride_id', 'status', 'calculation_version'],
                'ride_contributions_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ride_participant_contributions');
    }
};
