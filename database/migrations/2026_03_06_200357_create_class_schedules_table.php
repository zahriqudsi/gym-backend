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
        Schema::create('class_schedules', function (Blueprint $table) {

            $table->id();

            $table->foreignId('gym_class_id')->constrained();

            $table->foreignId('trainer_id')->constrained();

            $table->dateTime('scheduled_at');

            $table->integer('capacity');

            $table->integer('booked_count')->default(0);

            $table->string('room')->nullable();

            $table->enum('status',['scheduled','cancelled','completed'])->default('scheduled');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};