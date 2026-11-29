<?php

namespace App\Services\SportsApi\Normalizers;

class TeamNormalizer
{
    public function normalize(array $item): array
    {
        return [
            'external_id' => data_get($item, 'team.id'),
            'name' => data_get($item, 'team.name'),
            'code' => data_get($item, 'team.code'),
            'country' => data_get($item, 'team.country'),
            'founded' => data_get($item, 'team.founded'),
            'national' => data_get($item, 'team.national'),
            'logo' => data_get($item, 'team.logo'),

            'venue' => [
                'external_id' => data_get($item, 'venue.id'),
                'name' => data_get($item, 'venue.name'),
                'address' => data_get($item, 'venue.address'),
                'city' => data_get($item, 'venue.city'),
                'capacity' => data_get($item, 'venue.capacity'),
                'surface' => data_get($item, 'venue.surface'),
                'image' => data_get($item, 'venue.image'),
            ],
        ];
    }
}
