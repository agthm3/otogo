<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('driver_profiles', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('whatsapp_number');
            $table->string('bio', 300)->nullable()->after('photo_path');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_style', 30)->nullable()->default('emerald')->after('profile_picture');
        });
    }

    public function down(): void
    {
        Schema::table('driver_profiles', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'bio']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar_style');
        });
    }
};
