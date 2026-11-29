<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchParticipant extends Model
{
    protected $fillable = [
        'match_id', 'participant_id', 'side',
        'sort_order', 'score', 'result', 'is_winner',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'array',
            'sort_order' => 'integer',
            'is_winner' => 'boolean',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(SportsMatch::class, 'match_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }
}
