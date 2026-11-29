<?php

namespace App\Services\SportsApi\Normalizers;

class PlayerNormalizer
{
    public function normalize(array $item): array
    {
        return [
            'external_id' => data_get($item, 'player.id'),
            'name' => data_get($item, 'player.name'),
            'firstname' => data_get($item, 'player.firstname'),
            'lastname' => data_get($item, 'player.lastname'),
            'age' => data_get($item, 'player.age'),

            'birth' => [
                'date' => data_get($item, 'player.birth.date'),
                'place' => data_get($item, 'player.birth.place'),
                'country' => data_get($item, 'player.birth.country'),
            ],

            'nationality' => data_get($item, 'player.nationality'),
            'height' => data_get($item, 'player.height'),
            'weight' => data_get($item, 'player.weight'),
            'injured' => data_get($item, 'player.injured'),
            'photo' => data_get($item, 'player.photo'),
        ];
    }
}
