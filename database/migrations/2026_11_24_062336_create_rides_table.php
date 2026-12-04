
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rides', function (Blueprint $table) {
            $table->id();

            $table->foreignId('driver_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('vehicle_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('origin');
            $table->string('destination');

            $table->decimal('origin_latitude', 10, 7)->nullable();
            $table->decimal('origin_longitude', 10, 7)->nullable();

            $table->decimal('destination_latitude', 10, 7)->nullable();
            $table->decimal('destination_longitude', 10, 7)->nullable();

            $table->timestamp('departure_at');

            $table->unsignedSmallInteger('seats_offered');

            $table->decimal('total_cost', 10, 2);
            $table->decimal('cost_per_seat', 10, 2);

            $table->text('notes')->nullable();

            $table->string('status', 20)->default('scheduled');

            $table->timestamps();

            $table->index(['status', 'departure_at']);
            $table->index(['origin', 'destination']);
            $table->index('driver_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};
