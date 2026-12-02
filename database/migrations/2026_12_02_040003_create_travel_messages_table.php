<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_conversation_id')->constrained('travel_conversations')->cascadeOnDelete();
            $table->foreignId('sender_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['travel_conversation_id', 'created_at'], 'tm_conv_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_messages');
    }
};
