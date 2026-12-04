
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ride_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('passenger_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('seats_requested');

            $table->string('status', 20)->default('pending');

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['ride_id', 'passenger_id'],
                'bookings_ride_passenger_unique'
            );

            $table->index(['ride_id', 'status']);
            $table->index(['passenger_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
