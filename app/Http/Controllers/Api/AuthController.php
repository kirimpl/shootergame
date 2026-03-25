<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\PlayerSave;
use App\Models\User;
use App\Support\GameProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:40'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $player = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => trim($data['name']),
                'email' => strtolower(trim($data['email'])),
                'password' => $data['password'],
            ]);

            $player = Player::create([
                'user_id' => $user->id,
                'name' => trim($data['name']),
                'api_token' => Str::random(64),
            ]);

            $this->ensurePlayerProgress($player);

            return $player;
        });

        return response()->json(GameProgress::playerPayload($player->fresh()), 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower(trim($data['email'])))->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Неверный email или пароль.',
            ], 422);
        }

        $player = $user->player;

        if (!$player) {
            $player = Player::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'api_token' => Str::random(64),
            ]);
        } else {
            $player->update([
                'name' => $user->name,
            ]);
        }

        $this->ensurePlayerProgress($player);

        return response()->json(GameProgress::playerPayload($player->fresh()));
    }

    public function logout(string $token)
    {
        $player = Player::where('api_token', $token)->firstOrFail();

        $player->update([
            'api_token' => Str::random(64),
        ]);

        return response()->json([
            'message' => 'Logged out.',
        ]);
    }

    protected function ensurePlayerProgress(Player $player): void
    {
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
    }
}
