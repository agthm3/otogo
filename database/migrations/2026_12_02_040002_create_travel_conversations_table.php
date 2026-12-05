<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_departure_id')->constrained('travel_departures')->cascadeOnDelete();
            $table->foreignId('passenger_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('driver_profile_id')->constrained('driver_profiles')->cascadeOnDelete();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->unique(['travel_departure_id', 'passenger_user_id'], 'tc_departure_passenger_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_conversations');
    }
};
