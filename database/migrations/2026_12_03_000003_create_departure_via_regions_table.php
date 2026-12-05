<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departure_via_regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_departure_id')->constrained('travel_departures')->cascadeOnDelete();
            $table->foreignId('region_id')->constrained('regions')->cascadeOnDelete();
            $table->unsignedTinyInteger('stop_order')->default(1);
            $table->timestamps();

            $table->unique(['travel_departure_id', 'region_id'], 'dvr_dep_reg_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departure_via_regions');
    }
};
