<?php

namespace App\Services\SportsApi\Sync;

use App\Models\ApiProvider;
use App\Models\MatchParticipant;
use App\Models\Sport;
use App\Models\SportsMatch;
use App\Models\Venue;
use App\Services\SportsApi\Normalizers\FixtureNormalizer;
use App\Services\SportsApi\SportsApiManager;
use App\Services\SportsApi\Support\ApiMappingService;
use App\Services\SportsApi\Support\SyncLogService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class MatchSyncService
{
    public function __construct(
        private SportsApiManager $apiManager,
        private FixtureNormalizer $normalizer,
        private ApiMappingService $mappingService,
        private SyncLogService $logService
    ) {}

    public function sync(
        int $leagueId,
        int $seasonYear,
        array $filters = []
    ): array {
        if ($leagueId <= 0 || $seasonYear <= 0) {
            throw new RuntimeException(
                'Valid league and season are required.'
            );
        }

        $provider = ApiProvider::query()
            ->where('slug', 'api_sports')
            ->where('status', 'active')
            ->firstOrFail();

        $localLeagueId = $this->mappingService->findLocalId(
            $provider->id,
            'league',
            (string) $leagueId
        );

        $localSeasonId = $this->mappingService->findLocalId(
            $provider->id,
            'season',
            $leagueId . ':' . $seasonYear
        );

        if (!$localLeagueId || !$localSeasonId) {
            throw new RuntimeException(
                'League or season mapping not found.'
            );
        }

        $sport = Sport::where('slug', 'football')->firstOrFail();

        $filters = array_merge([
            'league' => $leagueId,
            'season' => $seasonYear,
        ], $filters);

        $log = $this->logService->start(
            $provider->id,
            'matches',
            'manual',
            ['filters' => $filters]
        );

        $stats = [
            'fetched' => 0,
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        try {
            $api = $this->apiManager->driver('api_sports');

            $result = $api->getMatches($filters);

            if (!empty($result['errors'])) {
                throw new RuntimeException(
                    'API-SPORTS Error: ' .
                        json_encode($result['errors'])
                );
            }

            $items = data_get($result, 'response', []);

            $stats['fetched'] = count($items);

            foreach ($items as $item) {
                $data = $this->normalizer->normalize($item);

                if (
                    empty($data['external_id']) ||
                    empty($data['date'])
                ) {
                    $stats['skipped']++;
                    continue;
                }

                $homeExternalId = data_get(
                    $data,
                    'teams.home.external_id'
                );

                $awayExternalId = data_get(
                    $data,
                    'teams.away.external_id'
                );

                $homeId = $this->mappingService->findLocalId(
                    $provider->id,
                    'team',
                    (string) $homeExternalId
                );

                $awayId = $this->mappingService->findLocalId(
                    $provider->id,
                    'team',
                    (string) $awayExternalId
                );

                if (!$homeId || !$awayId) {
                    $stats['skipped']++;
                    continue;
                }

                DB::transaction(function () use (
                    $data,
                    $provider,
                    $localLeagueId,
                    $localSeasonId,
                    $sport,
                    $homeId,
                    $awayId,
                    &$stats
                ) {
                    $externalId = (string) $data['external_id'];

                    $existingId = $this->mappingService->findLocalId(
                        $provider->id,
                        'match',
                        $externalId
                    );

                    $match = $existingId
                        ? SportsMatch::find($existingId)
                        : null;

                    $isExisting = $match !== null;

                    $match ??= new SportsMatch();

                    $venueId = $this->syncVenue(
                        $data['venue'] ?? [],
                        $provider->id
                    );

                    $homeName = data_get(
                        $data,
                        'teams.home.name'
                    );

                    $awayName = data_get(
                        $data,
                        'teams.away.name'
                    );

                    $status = data_get(
                        $data,
                        'status.short'
                    );

                    $match->fill([
                        'sport_id' => $sport->id,
                        'league_id' => $localLeagueId,
                        'season_id' => $localSeasonId,
                        'venue_id' => $venueId,
                        'name' => $homeName . ' vs ' . $awayName,
                        'round' => data_get($data, 'league.round'),
                        'status' => $this->mapStatus($status),

                        'score' => [
                            'goals' => $data['goals'] ?? [],
                            'periods' => $data['score'] ?? [],
                        ],

                        'clock' => [
                            'elapsed' => data_get(
                                $data,
                                'status.elapsed'
                            ),
                            'timezone' => $data['timezone'] ?? null,
                        ],

                        'starts_at' => Carbon::parse($data['date']),
                        'ended_at' => null,
                        'is_neutral' => false,
                        'is_featured' => false,

                        'metadata' => [
                            'external_id' => $externalId,
                            'referee' => $data['referee'] ?? null,
                            'raw_status' => $status,
                            'status_long' => data_get(
                                $data,
                                'status.long'
                            ),
                            'api_timestamp' => $data['timestamp'] ?? null,
                        ],
                    ]);

                    $match->save();

                    $this->mappingService->saveMapping(
                        $provider->id,
                        'match',
                        $match->id,
                        $externalId,
                        $match->name
                    );

                    $this->saveMatchParticipant(
                        $match->id,
                        $homeId,
                        'home',
                        1,
                        data_get($data, 'goals.home'),
                        data_get($data, 'teams.home.winner')
                    );

                    $this->saveMatchParticipant(
                        $match->id,
                        $awayId,
                        'away',
                        2,
                        data_get($data, 'goals.away'),
                        data_get($data, 'teams.away.winner')
                    );

                    $stats[$isExisting ? 'updated' : 'created']++;
                });
            }

            $this->logService->complete($log, $stats);

            return [
                'success' => true,
                'message' => 'Match synchronization completed.',
                'statistics' => $stats,
                'sync_log_id' => $log->id,
            ];
        } catch (Throwable $exception) {
            $this->logService->fail($log, $exception);

            throw $exception;
        }
    }


    private function saveMatchParticipant(
    int $matchId,
    int $participantId,
    string $side,
    int $sortOrder,
    mixed $goals,
    mixed $winner
): void {
    MatchParticipant::updateOrCreate(
        [
            'match_id' => $matchId,
            'participant_id' => $participantId,
        ],
        [
            'side' => $side,
            'sort_order' => $sortOrder,
            'score' => [
                'goals' => $goals,
            ],
            'result' => $winner === null
                ? null
                : ($winner ? 'W' : 'L'),
            'is_winner' => $winner === true,
        ]
    );
}


    private function syncVenue(
        array $data,
        int $providerId
    ): ?int {
        if (
            empty($data['external_id']) ||
            empty($data['name'])
        ) {
            return null;
        }

        $externalId = (string) $data['external_id'];

        $localId = $this->mappingService->findLocalId(
            $providerId,
            'venue',
            $externalId
        );

        $venue = $localId
            ? Venue::find($localId)
            : null;

        $venue ??= new Venue();

        $venue->fill([
            'name' => $data['name'],
            'city' => $data['city'] ?? null,
            'metadata' => [
                'external_id' => $externalId,
            ],
        ]);

        $venue->save();

        $this->mappingService->saveMapping(
            $providerId,
            'venue',
            $venue->id,
            $externalId,
            $venue->name
        );

        return $venue->id;
    }

    private function mapStatus(?string $status): string
    {
        return match ($status) {
            'NS' => 'scheduled',

            '1H', 'HT', '2H', 'ET', 'P', 'BT' => 'live',

            'FT', 'AET', 'PEN' => 'finished',

            'PST' => 'postponed',

            'CANC', 'ABD', 'AWD', 'WO' => 'cancelled',

            'SUSP', 'INT' => 'suspended',

            default => 'scheduled',
        };
    }
}
