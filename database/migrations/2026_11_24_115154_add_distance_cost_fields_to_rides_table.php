<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add distance-based cost fields to rides.
     */
    public function up(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->decimal('distance_km', 10, 3)
                ->nullable()
                ->after('destination_longitude');

            $table->decimal('cost_per_km', 8, 2)
                ->nullable()
                ->after('distance_km');
        });
    }

    /**
     * Remove the added fields.
     */
    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->dropColumn([
                'distance_km',
                'cost_per_km',
            ]);
        });
    }
};
