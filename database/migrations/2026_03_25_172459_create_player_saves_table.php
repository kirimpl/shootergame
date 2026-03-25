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
        Schema::create('player_saves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('unlocked_act')->default(1);
            $table->unsignedTinyInteger('selected_act')->default(1);
            $table->unsignedInteger('credits')->default(0);
            $table->unsignedInteger('total_runs')->default(0);
            $table->unsignedBigInteger('total_play_ms')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_saves');
    }
};
