<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rides', function (Blueprint $table) {

            $table->decimal('pickup_latitude', 10, 7)
                ->nullable()
                ->after('pickup_location');

            $table->decimal('pickup_longitude', 10, 7)
                ->nullable()
                ->after('pickup_latitude');

            $table->decimal('destination_latitude', 10, 7)
                ->nullable()
                ->after('destination');

            $table->decimal('destination_longitude', 10, 7)
                ->nullable()
                ->after('destination_latitude');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {

            $table->dropColumn([
                'pickup_latitude',
                'pickup_longitude',
                'destination_latitude',
                'destination_longitude',
            ]);

        });
    }
};