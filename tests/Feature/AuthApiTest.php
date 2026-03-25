<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\PlayerSave;
use App\Models\User;
use App\Support\GameProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_user_profile_progress_and_upgrades(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Pilot',
            'email' => 'pilot@example.com',
            'password' => 'secret12',
            'password_confirmation' => 'secret12',
        ]);

        $response->assertCreated()
            ->assertJsonPath('player.name', 'Pilot')
            ->assertJsonPath('player.email', 'pilot@example.com')
            ->assertJsonPath('save.unlocked_act', 1)
            ->assertJsonPath('save.selected_act', 1)
            ->assertJsonPath('save.credits', 0)
            ->assertJsonPath('save.tutorial_seen', []);

        $this->assertDatabaseHas('users', [
            'email' => 'pilot@example.com',
            'name' => 'Pilot',
        ]);
        $this->assertDatabaseCount('players', 1);
        $this->assertDatabaseCount('player_saves', 1);
        $this->assertDatabaseCount('player_upgrades', count(GameProgress::UPGRADES));
    }

    public function test_login_returns_existing_progress_and_tutorial_state(): void
    {
        $user = User::create([
            'name' => 'Pilot Login',
            'email' => 'pilot-login@example.com',
            'password' => 'secret12',
        ]);

        $player = Player::create([
            'user_id' => $user->id,
            'name' => 'Pilot Login',
            'api_token' => Str::random(64),
        ]);

        PlayerSave::create([
            'player_id' => $player->id,
            'unlocked_act' => 3,
            'selected_act' => 2,
            'credits' => 140,
            'total_runs' => 4,
            'total_play_ms' => 90000,
            'tutorial_seen' => ['mine', 'boss1'],
        ]);

        foreach (array_keys(GameProgress::UPGRADES) as $code) {
            $player->upgrades()->create([
                'code' => $code,
                'level' => $code === 'damage' ? 2 : 0,
            ]);
        }

        $response = $this->postJson('/api/auth/login', [
            'email' => 'pilot-login@example.com',
            'password' => 'secret12',
        ]);

        $response->assertOk()
            ->assertJsonPath('player.name', 'Pilot Login')
            ->assertJsonPath('player.email', 'pilot-login@example.com')
            ->assertJsonPath('save.unlocked_act', 3)
            ->assertJsonPath('save.selected_act', 2)
            ->assertJsonPath('save.credits', 140)
            ->assertJsonPath('save.tutorial_seen.0', 'mine')
            ->assertJsonPath('save.tutorial_seen.1', 'boss1')
            ->assertJsonPath('upgrades.damage', 2);
    }

    public function test_logout_rotates_api_token(): void
    {
        $user = User::create([
            'name' => 'Pilot Logout',
            'email' => 'pilot-logout@example.com',
            'password' => 'secret12',
        ]);

        $player = Player::create([
            'user_id' => $user->id,
            'name' => 'Pilot Logout',
            'api_token' => Str::random(64),
        ]);

        PlayerSave::create([
            'player_id' => $player->id,
            'unlocked_act' => 1,
            'selected_act' => 1,
            'credits' => 0,
            'total_runs' => 0,
            'total_play_ms' => 0,
            'tutorial_seen' => [],
        ]);

        $oldToken = $player->api_token;

        $this->postJson("/api/auth/logout/{$oldToken}")
            ->assertOk()
            ->assertJsonPath('message', 'Logged out.');

        $player->refresh();

        $this->assertNotSame($oldToken, $player->api_token);
    }
}
