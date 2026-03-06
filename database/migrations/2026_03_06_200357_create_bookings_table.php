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
        Schema::create('bookings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('member_id')->constrained();

            $table->foreignId('schedule_id')->constrained('class_schedules');

            $table->enum('status',['confirmed','cancelled','waitlisted','attended'])->default('confirmed');

            $table->timestamp('booked_at');

            $table->timestamp('cancelled_at')->nullable();

            $table->string('qr_code')->unique();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};