<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique();
            $table->string('ticket_code', 24)->unique();
            $table->foreignId('travel_departure_id')->constrained('travel_departures')->cascadeOnDelete();
            $table->foreignId('passenger_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('seats_count');
            $table->unsignedInteger('total_price');
            $table->text('pickup_notes')->nullable();
            $table->string('status', 30)->default('confirmed')->index(); // confirmed | cancelled | completed
            $table->string('payment_status', 30)->default('unpaid')->index(); // unpaid | paid
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['passenger_user_id', 'status'], 'tb_passenger_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_bookings');
    }
};
