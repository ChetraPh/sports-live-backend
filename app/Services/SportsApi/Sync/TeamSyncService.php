<?php

namespace App\Services\SportsApi\Sync;

use App\Models\ApiProvider;
use App\Models\Country;
use App\Models\Participant;
use App\Models\Season;
use App\Models\Team;
use App\Models\Venue;
use App\Services\SportsApi\Normalizers\TeamNormalizer;
use App\Services\SportsApi\SportsApiManager;
use App\Services\SportsApi\Support\ApiMappingService;
use App\Services\SportsApi\Support\SyncLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class TeamSyncService
{
    public function __construct(
        private SportsApiManager $apiManager,
        private TeamNormalizer $normalizer,
        private ApiMappingService $mappingService,
        private SyncLogService $logService
    ) {}

    public function sync(int $leagueId, int $seasonYear): array
    {
        if ($leagueId <= 0 || $seasonYear <= 0) {
            throw new InvalidArgumentException(
                'Valid league ID and season year are required.'
            );
        }

        $provider = ApiProvider::query()
            ->where('slug', 'api_sports')
            ->where('status', 'active')
            ->firstOrFail();

        $seasonExternalId = $leagueId . ':' . $seasonYear;

        $seasonLocalId = $this->mappingService->findLocalId(
            $provider->id,
            'season',
            $seasonExternalId
        );

        if (!$seasonLocalId) {
            throw new RuntimeException(
                'Season mapping not found. Sync the league first.'
            );
        }

        $season = Season::find($seasonLocalId);

        if (!$season) {
            throw new RuntimeException('Local season not found.');
        }

        $log = $this->logService->start(
            $provider->id,
            'teams',
            'manual',
            [
                'league' => $leagueId,
                'season' => $seasonYear,
            ]
        );

        $stats = [
            'fetched' => 0,
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        try {
            $api = $this->apiManager->driver('api_sports');

            $result = $api->getTeams([
                'league' => $leagueId,
                'season' => $seasonYear,
            ]);

            if (!empty($result['errors'])) {
                throw new RuntimeException(
                    'API-SPORTS Error: ' .
                    json_encode($result['errors'])
                );
            }

            $items = data_get($result, 'response', []);

            $stats['fetched'] = count($items);

            foreach ($items as $item) {
                $normalized = $this->normalizer->normalize($item);

                if (
                    empty($normalized['external_id']) ||
                    empty($normalized['name'])
                ) {
                    $stats['skipped']++;
                    continue;
                }

                DB::transaction(function () use (
                    $normalized,
                    $provider,
                    $season,
                    &$stats
                ) {
                    $externalId = (string) $normalized['external_id'];

                    $slug = Str::slug(
                        $normalized['name'] . '-' . $externalId
                    );

                    $existingMapping = $this->mappingService->findLocalId(
                        $provider->id,
                        'team',
                        $externalId
                    );

                    $participant = Participant::withTrashed()
                        ->where('type', 'team')
                        ->where('slug', $slug)
                        ->first();

                    $isExisting = $participant !== null ||
                        $existingMapping !== null;

                    if (!$participant) {
                        $participant = new Participant();
                    }

                    if ($participant->trashed()) {
                        $participant->restore();
                    }

                    $countryId = $this->syncCountry(
                        $normalized['country'] ?? null
                    );

                    $participant->fill([
                        'country_id' => $countryId,
                        'type' => 'team',
                        'name' => $normalized['name'],
                        'slug' => $slug,
                        'short_name' => $normalized['code'] ?? null,
                        'image_url' => $normalized['logo'] ?? null,
                        'metadata' => [
                            'external_id' => $externalId,
                            'national' => $normalized['national'] ?? false,
                        ],
                        'is_active' => true,
                    ]);

                    $participant->save();

                    $team = Team::withTrashed()
                        ->where('participant_id', $participant->id)
                        ->first();

                    if (!$team) {
                        $team = new Team();
                        $team->participant_id = $participant->id;
                    }

                    if ($team->trashed()) {
                        $team->restore();
                    }

                    $venueId = $this->syncVenue(
                        $normalized['venue'] ?? null,
                        $countryId,
                        $provider->id
                    );

                    $team->fill([
                        'founded_year' => isset($normalized['founded'])
                            ? (string) $normalized['founded']
                            : null,
                        'stadium_name' => data_get(
                            $normalized,
                            'venue.name'
                        ),
                        'metadata' => [
                            'national' => $normalized['national'] ?? false,
                            'venue_id' => $venueId,
                            'venue' => $normalized['venue'] ?? null,
                        ],
                    ]);

                    $team->save();

                    $this->mappingService->saveMapping(
                        $provider->id,
                        'team',
                        $participant->id,
                        $externalId,
                        $normalized['name']
                    );

                    $season->participants()->syncWithoutDetaching([
                        $participant->id,
                    ]);

                    $stats[$isExisting ? 'updated' : 'created']++;
                });
            }

            $this->logService->complete($log, $stats);

            return [
                'success' => true,
                'message' => 'Team synchronization completed.',
                'statistics' => $stats,
                'sync_log_id' => $log->id,
            ];

        } catch (Throwable $exception) {
            $this->logService->fail($log, $exception);

            throw $exception;
        }
    }

    private function syncCountry(?string $name): ?int
    {
        if (empty($name)) {
            return null;
        }

        $country = Country::query()
            ->where('name', trim($name))
            ->first();

        return $country?->id;
    }

    private function syncVenue(
        ?array $data,
        ?int $countryId,
        int $providerId
    ): ?int {
        if (empty($data) || empty($data['name'])) {
            return null;
        }

        $venue = null;

        if (!empty($data['id'])) {
            $localId = $this->mappingService->findLocalId(
                $providerId,
                'venue',
                (string) $data['id']
            );

            if ($localId) {
                $venue = Venue::find($localId);
            }
        }

        if (!$venue) {
            $venue = Venue::query()
                ->where('name', $data['name'])
                ->where('city', $data['city'] ?? null)
                ->first();
        }

        $venue ??= new Venue();

        $venue->fill([
            'country_id' => $countryId,
            'name' => $data['name'],
            'city' => $data['city'] ?? null,
            'address' => $data['address'] ?? null,
            'capacity' => $data['capacity'] ?? null,
            'surface' => $data['surface'] ?? null,
            'metadata' => [
                'image' => $data['image'] ?? null,
                'external_id' => $data['id'] ?? null,
            ],
        ]);

        $venue->save();

        if (!empty($data['id'])) {
            $this->mappingService->saveMapping(
                $providerId,
                'venue',
                $venue->id,
                (string) $data['id'],
                $data['name']
            );
        }

        return $venue->id;
    }
}
