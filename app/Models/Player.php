<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Player extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'participant_id', 'birth_date', 'nationality',
        'height', 'weight', 'preferred_foot', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'metadata' => 'array',
        ];
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(
            Team::class,
            'team_players'
        )->withPivot([
            'jersey_number', 'position',
            'joined_at', 'left_at', 'is_captain',
        ])->withTimestamps();
    }
}
