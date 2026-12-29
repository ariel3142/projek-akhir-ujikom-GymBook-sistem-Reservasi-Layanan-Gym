<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to create the reservations table.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('gym_service_id')->constrained('gym_services')->cascadeOnDelete();
            $table->date('reservation_date');
            $table->time('reservation_time');
            $table->integer('participants')->default(1);
            $table->integer('total_price');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['gym_service_id', 'reservation_date', 'reservation_time'], 'idx_service_schedule');
        });
    }

    /**
     * Reverse the migrations by dropping the reservations table.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
