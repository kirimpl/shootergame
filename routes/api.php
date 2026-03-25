<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ProgressController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout/{token}', [AuthController::class, 'logout']);
});

Route::prefix('profile')->group(function () {
    Route::post('/session', [ProfileController::class, 'session']);
    Route::get('/{token}', [ProfileController::class, 'show']);
});

Route::prefix('progress')->group(function () {
    Route::post('/{token}/select-act', [ProgressController::class, 'selectAct']);
    Route::post('/{token}/buy-upgrade', [ProgressController::class, 'buyUpgrade']);
    Route::post('/{token}/complete-act', [ProgressController::class, 'completeAct']);
    Route::post('/{token}/tutorial-seen', [ProgressController::class, 'markTutorialSeen']);
});

Route::get('/leaderboard', [LeaderboardController::class, 'index']);
