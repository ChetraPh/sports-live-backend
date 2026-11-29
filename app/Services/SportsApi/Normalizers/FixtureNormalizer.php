<?php

namespace App\Services\SportsApi\Normalizers;

class FixtureNormalizer
{
    public function normalize(array $item): array
    {
        return [
            'external_id' => data_get($item, 'fixture.id'),

            'referee' => data_get($item, 'fixture.referee'),
            'timezone' => data_get($item, 'fixture.timezone'),
            'date' => data_get($item, 'fixture.date'),
            'timestamp' => data_get($item, 'fixture.timestamp'),

            'venue' => [
                'external_id' => data_get($item, 'fixture.venue.id'),
                'name' => data_get($item, 'fixture.venue.name'),
                'city' => data_get($item, 'fixture.venue.city'),
            ],

            'status' => [
                'long' => data_get($item, 'fixture.status.long'),
                'short' => data_get($item, 'fixture.status.short'),
                'elapsed' => data_get($item, 'fixture.status.elapsed'),
            ],

            'league' => [
                'external_id' => data_get($item, 'league.id'),
                'name' => data_get($item, 'league.name'),
                'country' => data_get($item, 'league.country'),
                'logo' => data_get($item, 'league.logo'),
                'season' => data_get($item, 'league.season'),
                'round' => data_get($item, 'league.round'),
            ],

            'teams' => [
                'home' => [
                    'external_id' => data_get($item, 'teams.home.id'),
                    'name' => data_get($item, 'teams.home.name'),
                    'logo' => data_get($item, 'teams.home.logo'),
                    'winner' => data_get($item, 'teams.home.winner'),
                ],

                'away' => [
                    'external_id' => data_get($item, 'teams.away.id'),
                    'name' => data_get($item, 'teams.away.name'),
                    'logo' => data_get($item, 'teams.away.logo'),
                    'winner' => data_get($item, 'teams.away.winner'),
                ],
            ],

            'goals' => [
                'home' => data_get($item, 'goals.home'),
                'away' => data_get($item, 'goals.away'),
            ],

            'score' => [
                'halftime' => data_get($item, 'score.halftime'),
                'fulltime' => data_get($item, 'score.fulltime'),
                'extratime' => data_get($item, 'score.extratime'),
                'penalty' => data_get($item, 'score.penalty'),
            ],
        ];
    }
}
