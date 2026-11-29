<?php

namespace App\Services\SportsApi\Providers;

use App\Services\SportsApi\Contracts\SportsApiProviderInterface;

class MockSportsApiProvider implements SportsApiProviderInterface
{
    public function getProviderName(): string
    {
        return 'Mock Sports API';
    }

    public function getSports(): array
    {
        return [
            ['id' => 'football', 'name' => 'Football'],
            ['id' => 'basketball', 'name' => 'Basketball'],
            ['id' => 'tennis', 'name' => 'Tennis'],
        ];
    }

    public function getMatches(array $filters = []): array
    {
        return [
            'results' => 1,
            'response' => [
                [
                    'id' => 'mock_match_001',
                    'sport' => 'football',
                    'home_team' => 'Manchester City',
                    'away_team' => 'Arsenal',
                    'home_score' => 2,
                    'away_score' => 1,
                    'status' => 'live',
                ],
            ],
        ];
    }

    public function getMatch(string $externalId): array
    {
        return [
            'id' => $externalId,
            'home_team' => 'Manchester City',
            'away_team' => 'Arsenal',
            'status' => 'live',
        ];
    }

    public function getTeams(array $filters = []): array
    {
        return [
            ['id' => 'team_001', 'name' => 'Manchester City'],
            ['id' => 'team_002', 'name' => 'Arsenal'],
        ];
    }

    public function getPlayers(array $filters = []): array
    {
        return [
            ['id' => 'player_001', 'name' => 'Erling Haaland'],
            ['id' => 'player_002', 'name' => 'Bukayo Saka'],
        ];
    }

    public function getLeagues(array $filters = []): array
    {
        return [
            ['id' => 'league_001', 'name' => 'Premier League'],
            ['id' => 'league_002', 'name' => 'La Liga'],
        ];
    }
}
