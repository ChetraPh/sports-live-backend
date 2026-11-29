<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'round' => $this->round,
            'stage' => $this->stage,
            'status' => $this->status,
            'score' => $this->score,
            'clock' => $this->clock,
            'starts_at' => $this->starts_at,
            'ended_at' => $this->ended_at,
            'is_neutral' => $this->is_neutral,
            'is_featured' => $this->is_featured,

            'sport' => $this->whenLoaded('sport', function () {
                return [
                    'id' => $this->sport->id,
                    'name' => $this->sport->name,
                    'slug' => $this->sport->slug,
                ];
            }),

            'league' => $this->whenLoaded('league', function () {
                return $this->league ? [
                    'id' => $this->league->id,
                    'name' => $this->league->name,
                    'logo_url' => $this->league->logo_url,
                ] : null;
            }),

            'season' => $this->whenLoaded('season', function () {
                return $this->season ? [
                    'id' => $this->season->id,
                    'name' => $this->season->name,
                    'is_current' => $this->season->is_current,
                ] : null;
            }),

            'venue' => $this->whenLoaded('venue', function () {
                return $this->venue ? [
                    'id' => $this->venue->id,
                    'name' => $this->venue->name,
                    'city' => $this->venue->city,
                ] : null;
            }),

            'participants' => $this->whenLoaded(
                'participants',
                function () {
                    return $this->participants
                        ->sortBy('pivot.sort_order')
                        ->values()
                        ->map(fn($participant) => [
                            'id' => $participant->id,
                            'name' => $participant->name,
                            'short_name' => $participant->short_name,
                            'image_url' => $participant->image_url,

                            'side' => $participant->pivot->side,
                            'score' => is_string($participant->pivot->score)
                                ? json_decode($participant->pivot->score, true)
                                : $participant->pivot->score,
                            'result' => $participant->pivot->result,
                            'is_winner' => $participant->pivot->is_winner,

                        ]);
                }
            ),
        ];
    }
}
