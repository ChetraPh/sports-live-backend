<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeagueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sport_id' => $this->sport_id,
            'country_id' => $this->country_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'logo_url' => $this->logo_url,
            'description' => $this->description,
            'is_active' => $this->is_active,

            'sport' => $this->whenLoaded('sport', function () {
                return [
                    'id' => $this->sport->id,
                    'name' => $this->sport->name,
                    'slug' => $this->sport->slug,
                ];
            }),

            'country' => $this->whenLoaded('country', function () {
                return $this->country ? [
                    'id' => $this->country->id,
                    'name' => $this->country->name,
                    'code' => $this->country->code,
                    'flag_url' => $this->country->flag_url,
                ] : null;
            }),

            'seasons' => $this->whenLoaded('seasons', function () {
                return $this->seasons->map(fn ($season) => [
                    'id' => $season->id,
                    'name' => $season->name,
                    'start_date' => $season->start_date,
                    'end_date' => $season->end_date,
                    'is_current' => $season->is_current,
                ]);
            }),
        ];
    }
}
