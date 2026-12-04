<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_verification_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_profile_id')
                ->constrained('student_profiles')
                ->cascadeOnDelete();

            $table->foreignId('reviewed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('decision', 20);
            $table->text('remarks')->nullable();
            $table->timestamp('reviewed_at');

            $table->timestamps();

            $table->index(
                ['student_profile_id', 'reviewed_at'],
                'verification_reviews_profile_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_verification_reviews');
    }
};
