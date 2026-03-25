<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaderboardEntry;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'act' => ['nullable', 'integer', 'min:1', 'max:10'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = LeaderboardEntry::query()
            ->select(['player_name', 'act', 'score', 'clear_time_ms', 'created_at'])
            ->orderBy('clear_time_ms')
            ->orderByDesc('score');

        if (!empty($data['act'])) {
            $query->where('act', $data['act']);
        }

        return response()->json([
            'items' => $query->limit($data['limit'] ?? 10)->get(),
        ]);
    }
}
