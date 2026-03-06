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
        Schema::create('workout_logs', function (Blueprint $table) {

            $table->id();

            $table->foreignId('trainee_id')->constrained();

            $table->foreignId('exercise_id')->constrained();

            $table->foreignId('program_id')->constrained('workout_programs');

            $table->date('logged_at');

            $table->integer('sets_completed')->nullable();

            $table->integer('reps_completed')->nullable();

            $table->decimal('weight_used_kg',5,2)->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_logs');
    }
};