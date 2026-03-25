<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\PlayerSave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TutorialProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_tutorial_seen_is_persisted_and_deduplicated(): void
    {
        $user = User::create([
            'name' => 'Tutorial Pilot',
            'email' => 'tutorial@example.com',
            'password' => 'secret12',
        ]);

        $player = Player::create([
            'user_id' => $user->id,
            'name' => 'Tutorial Pilot',
            'api_token' => Str::random(64),
        ]);

        PlayerSave::create([
            'player_id' => $player->id,
            'unlocked_act' => 1,
            'selected_act' => 1,
            'credits' => 0,
            'total_runs' => 0,
            'total_play_ms' => 0,
            'tutorial_seen' => ['mine'],
        ]);

        $this->postJson("/api/progress/{$player->api_token}/tutorial-seen", [
            'key' => 'mine',
        ])->assertOk()
            ->assertJsonPath('tutorial_seen.0', 'mine');

        $this->postJson("/api/progress/{$player->api_token}/tutorial-seen", [
            'key' => 'boss1',
        ])->assertOk()
            ->assertJsonPath('tutorial_seen.0', 'mine')
            ->assertJsonPath('tutorial_seen.1', 'boss1');

        $this->getJson("/api/profile/{$player->api_token}")
            ->assertOk()
            ->assertJsonPath('save.tutorial_seen.0', 'mine')
            ->assertJsonPath('save.tutorial_seen.1', 'boss1');
    }
}
