<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MatchResource;
use App\Models\SportsMatch;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MatchController extends Controller
{
    /**
     * Shared query for match relationships.
     */
    private function matchQuery()
    {
        return SportsMatch::query()->with([
            'sport',
            'league',
            'season',
            'venue',
            'participants.country',
        ]);
    }

    /**
     * Display matches with filters and pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'sport_id' => ['sometimes', 'integer', 'exists:sports,id'],
            'league_id' => ['sometimes', 'integer', 'exists:leagues,id'],
            'season_id' => ['sometimes', 'integer', 'exists:seasons,id'],
            'status' => ['sometimes', 'string', 'max:30'],
            'date_from' => ['sometimes', 'date_format:Y-m-d'],
            'date_to' => [
                'sometimes',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
            'featured' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $matches = $this->matchQuery()
            ->when(
                $request->filled('sport_id'),
                fn ($query) => $query->where(
                    'sport_id',
                    $validated['sport_id']
                )
            )
            ->when(
                $request->filled('league_id'),
                fn ($query) => $query->where(
                    'league_id',
                    $validated['league_id']
                )
            )
            ->when(
                $request->filled('season_id'),
                fn ($query) => $query->where(
                    'season_id',
                    $validated['season_id']
                )
            )
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where(
                    'status',
                    $validated['status']
                )
            )
            ->when(
                $request->filled('date_from'),
                fn ($query) => $query->whereDate(
                    'starts_at',
                    '>=',
                    $validated['date_from']
                )
            )
            ->when(
                $request->filled('date_to'),
                fn ($query) => $query->whereDate(
                    'starts_at',
                    '<=',
                    $validated['date_to']
                )
            )
            ->when(
                $request->filled('featured'),
                fn ($query) => $query->where(
                    'is_featured',
                    $validated['featured']
                )
            )
            ->orderBy('starts_at')
            ->paginate($validated['per_page'] ?? 20);

        return MatchResource::collection($matches);
    }

    /**
     * Display currently live matches.
     */
    public function live(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'sport_id' => ['sometimes', 'integer', 'exists:sports,id'],
            'league_id' => ['sometimes', 'integer', 'exists:leagues,id'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $matches = $this->matchQuery()
            ->where('status', 'live')
            ->when(
                $request->filled('sport_id'),
                fn ($query) => $query->where(
                    'sport_id',
                    $validated['sport_id']
                )
            )
            ->when(
                $request->filled('league_id'),
                fn ($query) => $query->where(
                    'league_id',
                    $validated['league_id']
                )
            )
            ->orderBy('starts_at')
            ->paginate($validated['per_page'] ?? 20);

        return MatchResource::collection($matches);
    }

    /**
     * Display a single match.
     */
    public function show(SportsMatch $match): MatchResource
    {
        $match->load([
            'sport',
            'league',
            'season',
            'venue',
            'participants.country',
        ]);

        return new MatchResource($match);
    }
}
