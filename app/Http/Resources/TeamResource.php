<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'participant_id' => $this->participant_id,
            'founded_year' => $this->founded_year,
            'stadium_name' => $this->stadium_name,
            'website' => $this->website,
            'coach_name' => $this->coach_name,

            'participant' => $this->whenLoaded(
                'participant',
                function () {
                    return [
                        'id' => $this->participant->id,
                        'name' => $this->participant->name,
                        'short_name' => $this->participant->short_name,
                        'slug' => $this->participant->slug,
                        'image_url' => $this->participant->image_url,
                        'country' => $this->participant->country
                            ? [
                                'id' => $this->participant->country->id,
                                'name' => $this->participant->country->name,
                                'code' => $this->participant->country->code,
                                'flag_url' => $this->participant->country->flag_url,
                            ]
                            : null,
                    ];
                }
            ),
        ];
    }
}
