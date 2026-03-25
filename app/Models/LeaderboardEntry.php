<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaderboardEntry extends Model
{
    protected $fillable = [
        'player_id',
        'player_name',
        'act',
        'score',
        'clear_time_ms',
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
