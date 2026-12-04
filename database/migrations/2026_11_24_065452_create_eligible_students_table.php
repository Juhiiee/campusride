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
        Schema::create('eligible_students', function (Blueprint $table) {
            $table->id();

            // Student's university enrollment details
            $table->string('enrollment_number', 100)->unique();
            $table->string('student_name');
            $table->string('department');
            $table->string('program');

            // Link to the registered CampusRide account
            $table->foreignId('registered_user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();

            // Registration timestamp
            $table->timestamp('registered_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eligible_students');
    }
};
