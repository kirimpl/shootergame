<?php

namespace App\Support;

use App\Models\Player;

class GameProgress
{
    public const MAX_ACT = 10;

    public const UPGRADES = [
        'damage' => ['max' => 5, 'base_cost' => 60],
        'fire_rate' => ['max' => 5, 'base_cost' => 55],
        'spread' => ['max' => 3, 'base_cost' => 90],
        'hull' => ['max' => 3, 'base_cost' => 80],
    ];

    public static function defaultUpgradePayload(): array
    {
        return collect(self::UPGRADES)
            ->map(fn () => 0)
            ->all();
    }

    public static function upgradeCost(string $code, int $nextLevel): int
    {
        $config = self::UPGRADES[$code] ?? null;

        if (!$config) {
            return PHP_INT_MAX;
        }

        return $config['base_cost'] * $nextLevel;
    }

    public static function playerPayload(Player $player): array
    {
        $player->loadMissing(['progress', 'upgrades', 'user']);

        $save = $player->progress;
        $upgrades = self::defaultUpgradePayload();

        foreach ($player->upgrades as $upgrade) {
            $upgrades[$upgrade->code] = $upgrade->level;
        }

        return [
            'player' => [
                'name' => $player->name,
                'token' => $player->api_token,
                'email' => $player->user?->email,
            ],
            'save' => [
                'unlocked_act' => $save->unlocked_act,
                'selected_act' => $save->selected_act,
                'credits' => $save->credits,
                'total_runs' => $save->total_runs,
                'total_play_ms' => $save->total_play_ms,
                'tutorial_seen' => $save->tutorial_seen ?? [],
            ],
            'upgrades' => $upgrades,
            'upgrade_meta' => self::UPGRADES,
            'max_act' => self::MAX_ACT,
        ];
    }
}
