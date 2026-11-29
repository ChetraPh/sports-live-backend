<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SportsMatch extends Model
{
    use SoftDeletes;

    protected $table = 'matches';

    protected $fillable = [
        'sport_id', 'league_id', 'season_id', 'venue_id',
        'name', 'round', 'stage', 'status', 'score',
        'clock', 'starts_at', 'ended_at',
        'is_neutral', 'is_featured', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'array',
            'clock' => 'array',
            'metadata' => 'array',
            'starts_at' => 'datetime',
            'ended_at' => 'datetime',
            'is_neutral' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(
            Participant::class,
            'match_participants',
            'match_id',
            'participant_id'
        )->withPivot([
            'side', 'sort_order', 'score',
            'result', 'is_winner',
        ])->withTimestamps();
    }
}
