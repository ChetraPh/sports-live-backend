<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Standing extends Model
{
    protected $fillable = [
        'season_id', 'participant_id', 'group_name',
        'position', 'played', 'won', 'drawn', 'lost',
        'points_for', 'points_against', 'points',
        'form', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'played' => 'integer',
            'won' => 'integer',
            'drawn' => 'integer',
            'lost' => 'integer',
            'points_for' => 'integer',
            'points_against' => 'integer',
            'points' => 'integer',
            'form' => 'array',
            'metadata' => 'array',
        ];
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }
}
