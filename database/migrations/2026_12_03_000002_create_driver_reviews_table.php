<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_booking_id')->unique()->constrained('travel_bookings')->cascadeOnDelete();
            $table->foreignId('travel_departure_id')->constrained('travel_departures')->cascadeOnDelete();
            $table->foreignId('driver_profile_id')->constrained('driver_profiles')->cascadeOnDelete();
            $table->foreignId('passenger_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // 1..5
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['driver_profile_id', 'rating'], 'dr_driver_rating_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_reviews');
    }
};
