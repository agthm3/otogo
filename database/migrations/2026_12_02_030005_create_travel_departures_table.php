<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_departures', function (Blueprint $table) {
            $table->id();
            $table->string('public_id', 16)->unique();
            $table->foreignId('driver_profile_id')->constrained('driver_profiles')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->foreignId('origin_region_id')->constrained('regions')->restrictOnDelete();
            $table->foreignId('destination_region_id')->constrained('regions')->restrictOnDelete();
            $table->foreignId('boarding_point_id')->nullable()->constrained('boarding_points')->nullOnDelete();

            // Historical snapshots
            $table->string('driver_display_name');
            $table->string('vehicle_snapshot');
            $table->string('vehicle_photo_path')->nullable();
            $table->string('boarding_name');
            $table->string('boarding_landmark')->nullable();
            $table->decimal('boarding_latitude', 10, 7);
            $table->decimal('boarding_longitude', 10, 7);
            $table->string('dropoff_area');
            $table->boolean('offers_pickup')->default(false);
            $table->string('pickup_area')->nullable();
            $table->text('pickup_notes')->nullable();

            // Schedule & pricing
            $table->date('departure_date');
            $table->string('schedule_mode', 20); // fixed | waiting
            $table->time('departure_time')->nullable();
            $table->time('estimated_departure_time')->nullable();
            $table->dateTime('accepting_until');
            $table->unsignedInteger('price_per_seat');
            $table->unsignedTinyInteger('total_seats');
            $table->unsignedTinyInteger('available_seats');
            $table->string('status', 30)->default('scheduled'); // scheduled | ngetem | departed | completed | cancelled | expired

            // Moderation
            $table->boolean('is_hidden')->default(false);
            $table->text('moderation_reason')->nullable();
            $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('moderated_at')->nullable();

            $table->timestamps();

            $table->index(['origin_region_id', 'destination_region_id', 'departure_date', 'status', 'is_hidden'], 'td_search_idx');
            $table->index(['driver_profile_id', 'status'], 'td_driver_status_idx');
            $table->index(['vehicle_id', 'status'], 'td_vehicle_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_departures');
    }
};
