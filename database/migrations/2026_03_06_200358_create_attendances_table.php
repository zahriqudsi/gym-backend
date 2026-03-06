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
        Schema::create('attendances', function (Blueprint $table) {

            $table->id();

            $table->foreignId('member_id')->constrained();

            $table->foreignId('booking_id')->nullable()->constrained();

            $table->dateTime('check_in_at');

            $table->dateTime('check_out_at')->nullable();

            $table->enum('method',['qr','manual','nfc'])->default('qr');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};