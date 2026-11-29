<?php

namespace App\Services\SportsApi\Normalizers;

class LeagueNormalizer
{
    public function normalize(array $item): array
    {
        return [
            'external_id' => data_get($item, 'league.id'),
            'name' => data_get($item, 'league.name'),
            'type' => data_get($item, 'league.type'),
            'logo' => data_get($item, 'league.logo'),

            'country' => [
                'name' => data_get($item, 'country.name'),
                'code' => data_get($item, 'country.code'),
                'flag' => data_get($item, 'country.flag'),
            ],

            'seasons' => collect(
                data_get($item, 'seasons', [])
            )->map(fn ($season) => [
                'year' => data_get($season, 'year'),
                'start' => data_get($season, 'start'),
                'end' => data_get($season, 'end'),
                'current' => data_get($season, 'current'),
            ])->values()->all(),
        ];
    }
}
