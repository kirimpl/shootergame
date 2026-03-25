<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('player_saves', function (Blueprint $table) {
            $table->json('tutorial_seen')->nullable()->after('total_play_ms');
        });
    }

    public function down(): void
    {
        Schema::table('player_saves', function (Blueprint $table) {
            $table->dropColumn('tutorial_seen');
        });
    }
};
