<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Participant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'country_id', 'type', 'name', 'slug',
        'short_name', 'image_url', 'metadata', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function team(): HasOne
    {
        return $this->hasOne(Team::class);
    }

    public function player(): HasOne
    {
        return $this->hasOne(Player::class);
    }

    public function seasons(): BelongsToMany
    {
        return $this->belongsToMany(
            Season::class,
            'season_participants'
        )->withPivot(['group_name', 'status'])
         ->withTimestamps();
    }

    public function matches(): BelongsToMany
    {
        return $this->belongsToMany(
            SportsMatch::class,
            'match_participants',
            'participant_id',
            'match_id'
        )->withPivot([
            'side', 'sort_order', 'score',
            'result', 'is_winner',
        ])->withTimestamps();
    }

    public function standings(): HasMany
    {
        return $this->hasMany(Standing::class);
    }
}
