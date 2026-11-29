<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeagueResource;
use App\Models\League;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LeagueController extends Controller
{
    /**
     * Display leagues with pagination and filters.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'sport_id' => ['sometimes', 'integer', 'exists:sports,id'],
            'country_id' => ['sometimes', 'integer', 'exists:countries,id'],
            'search' => ['sometimes', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $leagues = League::query()
            ->with(['sport', 'country'])
            ->where('is_active', true)
            ->when(
                $request->filled('sport_id'),
                fn ($query) => $query->where('sport_id', $validated['sport_id'])
            )
            ->when(
                $request->filled('country_id'),
                fn ($query) => $query->where('country_id', $validated['country_id'])
            )
            ->when(
                $request->filled('search'),
                fn ($query) => $query->where(
                    'name',
                    'ILIKE',
                    '%' . $validated['search'] . '%'
                )
            )
            ->orderBy('name')
            ->paginate($validated['per_page'] ?? 20);

        return LeagueResource::collection($leagues);
    }

    /**
     * Display a single league.
     */
    public function show(League $league): LeagueResource
    {
        abort_unless($league->is_active, 404);

        $league->load([
            'sport',
            'country',
            'seasons',
        ]);

        return new LeagueResource($league);
    }
}
