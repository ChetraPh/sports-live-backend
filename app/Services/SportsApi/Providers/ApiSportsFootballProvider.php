<?php

namespace App\Services\SportsApi\Providers;

use App\Services\SportsApi\Contracts\SportsApiProviderInterface;
use App\Services\SportsApi\SportsApiHttpClient;

class ApiSportsFootballProvider implements SportsApiProviderInterface
{
    public function __construct(
        private SportsApiHttpClient $client
    ) {
    }

    public function getProviderName(): string
    {
        return 'API-SPORTS Football';
    }

    public function getSports(): array
    {
        return [
            [
                'id' => 'football',
                'name' => 'Football',
                'provider' => 'api_sports',
            ],
        ];
    }

    public function getMatches(array $filters = []): array
    {
        return $this->client->get('fixtures', $filters);
    }

    public function getMatch(string $externalId): array
    {
        return $this->client->get('fixtures', [
            'id' => $externalId,
        ]);
    }

    public function getTeams(array $filters = []): array
    {
        return $this->client->get('teams', $filters);
    }

    public function getPlayers(array $filters = []): array
    {
        return $this->client->get('players', $filters);
    }

    public function getLeagues(array $filters = []): array
    {
        return $this->client->get('leagues', $filters);
    }
}
