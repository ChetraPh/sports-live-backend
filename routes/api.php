<?php

use App\Http\Controllers\Api\V1\SportController;
use App\Http\Controllers\Api\V1\LeagueController;
use App\Http\Controllers\Api\V1\TeamController;
use App\Http\Controllers\Api\V1\MatchController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Middleware\EnsureApiAuthentication;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Health
    Route::get('/health', function () {
        return response()->json([
            'success' => true,
            'message' => 'SportsLive API is running.',
            'version' => 'v1',
        ]);
    });

    // Sports
    Route::get('/sports', [SportController::class, 'index']);
    Route::get('/sports/{sport}', [SportController::class, 'show']);

    // Leagues
    Route::get('/leagues', [LeagueController::class, 'index']);
    Route::get('/leagues/{league}', [LeagueController::class, 'show']);

    // Teams
    Route::get('/teams', [TeamController::class, 'index']);
    Route::get('/teams/{team}', [TeamController::class, 'show']);

    // Matches
    Route::get('/matches/live', [MatchController::class, 'live']);
    Route::get('/matches', [MatchController::class, 'index']);
    Route::get('/matches/{match}', [MatchController::class, 'show']);

    // Public Authentication Routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Authentication Routes
    // Route::middleware('auth:sanctum')->group(function () {
    //     Route::get('/me', [AuthController::class, 'me']);
    //     Route::post('/logout', [AuthController::class, 'logout']);
    // });

    Route::middleware(EnsureApiAuthentication::class)->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});
