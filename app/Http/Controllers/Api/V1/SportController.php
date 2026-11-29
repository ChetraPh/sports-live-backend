<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SportResource;
use App\Models\Sport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SportController extends Controller
{
    /**
     * Display all active sports.
     */
    public function index(): AnonymousResourceCollection
    {
        $sports = Sport::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return SportResource::collection($sports);
    }

    /**
     * Display a single sport.
     */
    public function show(Sport $sport): SportResource
    {
        abort_unless($sport->is_active, 404);

        return new SportResource($sport);
    }
}
