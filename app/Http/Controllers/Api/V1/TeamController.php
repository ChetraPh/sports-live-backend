<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeamResource;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TeamController extends Controller
{
    /**
     * Display teams with pagination and filters.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['sometimes', 'string', 'max:100'],
            'country_id' => ['sometimes', 'integer', 'exists:countries,id'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $teams = Team::query()
            ->with(['participant.country'])
            ->whereHas('participant', function ($query) {
                $query->where('is_active', true);
            })
            ->when(
                $request->filled('search'),
                function ($query) use ($validated) {
                    $query->whereHas('participant', function ($participantQuery) use ($validated) {
                        $participantQuery->where(
                            'name',
                            'ILIKE',
                            '%' . $validated['search'] . '%'
                        );
                    });
                }
            )
            ->when(
                $request->filled('country_id'),
                function ($query) use ($validated) {
                    $query->whereHas('participant', function ($participantQuery) use ($validated) {
                        $participantQuery->where(
                            'country_id',
                            $validated['country_id']
                        );
                    });
                }
            )
            ->orderBy('id')
            ->paginate($validated['per_page'] ?? 20);

        return TeamResource::collection($teams);
    }

    /**
     * Display a single team.
     */
    public function show(Team $team): TeamResource
    {
        abort_unless(
            $team->participant?->is_active,
            404
        );

        $team->load('participant.country');

        return new TeamResource($team);
    }
}
