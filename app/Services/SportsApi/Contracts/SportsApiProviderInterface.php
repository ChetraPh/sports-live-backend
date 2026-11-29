<?php

namespace App\Services\SportsApi\Contracts;

interface SportsApiProviderInterface
{
    public function getProviderName(): string;

    public function getSports(): array;

    public function getMatches(array $filters = []): array;

    public function getMatch(string $externalId): array;

    public function getTeams(array $filters = []): array;

    public function getPlayers(array $filters = []): array;

    public function getLeagues(array $filters = []): array;
}
