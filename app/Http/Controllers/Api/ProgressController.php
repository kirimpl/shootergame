<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaderboardEntry;
use App\Models\Player;
use App\Support\GameProgress;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    protected function playerByToken(string $token): Player
    {
        return Player::where('api_token', $token)
            ->with(['progress', 'upgrades'])
            ->firstOrFail();
    }

    public function selectAct(Request $request, string $token)
    {
        $data = $request->validate([
            'act' => ['required', 'integer', 'min:1', 'max:' . GameProgress::MAX_ACT],
        ]);

        $player = $this->playerByToken($token);
        $save = $player->progress;

        if ($data['act'] > $save->unlocked_act) {
            return response()->json([
                'message' => 'Act is locked.',
            ], 422);
        }

        $save->update([
            'selected_act' => $data['act'],
        ]);

        return response()->json(GameProgress::playerPayload($player->fresh(['progress', 'upgrades'])));
    }

    public function buyUpgrade(Request $request, string $token)
    {
        $data = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $player = $this->playerByToken($token);
        $save = $player->progress;
        $upgrade = $player->upgrades->firstWhere('code', $data['code']);
        $meta = GameProgress::UPGRADES[$data['code']] ?? null;

        if (!$upgrade || !$meta) {
            return response()->json(['message' => 'Unknown upgrade.'], 422);
        }

        if ($upgrade->level >= $meta['max']) {
            return response()->json(['message' => 'Upgrade is already maxed.'], 422);
        }

        $nextLevel = $upgrade->level + 1;
        $cost = GameProgress::upgradeCost($data['code'], $nextLevel);

        if ($save->credits < $cost) {
            return response()->json(['message' => 'Not enough credits.'], 422);
        }

        $save->decrement('credits', $cost);
        $upgrade->update(['level' => $nextLevel]);

        return response()->json(GameProgress::playerPayload($player->fresh(['progress', 'upgrades'])));
    }

    public function completeAct(Request $request, string $token)
    {
        $data = $request->validate([
            'act' => ['required', 'integer', 'min:1', 'max:' . GameProgress::MAX_ACT],
            'clear_time_ms' => ['required', 'integer', 'min:1'],
            'score' => ['nullable', 'integer', 'min:0'],
        ]);

        $player = $this->playerByToken($token);
        $save = $player->progress;
        $score = $data['score'] ?? 0;
        $creditsAward = (int) round(($data['act'] * 40) + ($score * 0.35));
        $nextUnlockedAct = min(GameProgress::MAX_ACT, max($save->unlocked_act, $data['act'] + 1));

        LeaderboardEntry::create([
            'player_id' => $player->id,
            'player_name' => $player->name,
            'act' => $data['act'],
            'score' => $score,
            'clear_time_ms' => $data['clear_time_ms'],
        ]);

        $save->update([
            'unlocked_act' => $nextUnlockedAct,
            'selected_act' => min($nextUnlockedAct, max($save->selected_act, $data['act'] + 1)),
            'credits' => $save->credits + $creditsAward,
            'total_runs' => $save->total_runs + 1,
            'total_play_ms' => $save->total_play_ms + $data['clear_time_ms'],
        ]);

        return response()->json([
            'credits_awarded' => $creditsAward,
            'profile' => GameProgress::playerPayload($player->fresh(['progress', 'upgrades'])),
        ]);
    }

    public function markTutorialSeen(Request $request, string $token)
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'min:2', 'max:40'],
        ]);

        $player = $this->playerByToken($token);
        $save = $player->progress;
        $seen = collect($save->tutorial_seen ?? [])
            ->push($data['key'])
            ->unique()
            ->values()
            ->all();

        $save->update([
            'tutorial_seen' => $seen,
        ]);

        return response()->json([
            'tutorial_seen' => $seen,
        ]);
    }
}
