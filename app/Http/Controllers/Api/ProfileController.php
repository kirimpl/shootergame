<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\PlayerSave;
use App\Support\GameProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function session(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:40'],
            'token' => ['nullable', 'string', 'size:64'],
        ]);

        $player = null;

        if (!empty($data['token'])) {
            $player = Player::where('api_token', $data['token'])->first();
        }

        if (!$player) {
            $player = Player::create([
                'name' => trim($data['name']),
                'api_token' => Str::random(64),
            ]);
        } else {
            $player->update([
                'name' => trim($data['name']),
            ]);
        }

        PlayerSave::firstOrCreate(
            ['player_id' => $player->id],
            [
                'unlocked_act' => 1,
                'selected_act' => 1,
                'credits' => 0,
                'total_runs' => 0,
                'total_play_ms' => 0,
                'tutorial_seen' => [],
            ]
        );

        foreach (array_keys(GameProgress::UPGRADES) as $code) {
            $player->upgrades()->firstOrCreate(
                ['code' => $code],
                ['level' => 0]
            );
        }

        return response()->json(GameProgress::playerPayload($player->fresh()));
    }

    public function show(string $token)
    {
        $player = Player::where('api_token', $token)->firstOrFail();

        return response()->json(GameProgress::playerPayload($player));
    }
}
