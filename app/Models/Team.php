<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'participant_id', 'founded_year',
        'stadium_name', 'website', 'coach_name', 'metadata',
    ];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function players(): BelongsToMany
    {
        return $this->belongsToMany(
            Player::class,
            'team_players'
        )->withPivot([
            'jersey_number', 'position',
            'joined_at', 'left_at', 'is_captain',
        ])->withTimestamps();
    }
}
