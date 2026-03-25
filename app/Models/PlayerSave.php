<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerSave extends Model
{
    protected $fillable = [
        'player_id',
        'unlocked_act',
        'selected_act',
        'credits',
        'total_runs',
        'total_play_ms',
        'tutorial_seen',
    ];

    protected function casts(): array
    {
        return [
            'tutorial_seen' => 'array',
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
