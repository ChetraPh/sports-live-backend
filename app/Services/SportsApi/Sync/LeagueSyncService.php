<?php

namespace App\Services\SportsApi\Sync;

use App\Models\ApiProvider;
use App\Models\Country;
use App\Models\League;
use App\Models\Season;
use App\Models\Sport;
use App\Services\SportsApi\SportsApiManager;
use App\Services\SportsApi\Normalizers\LeagueNormalizer;
use App\Services\SportsApi\Support\ApiMappingService;
use App\Services\SportsApi\Support\SyncLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use InvalidArgumentException;
use Throwable;

class LeagueSyncService
{
    public function __construct(
        private SportsApiManager $apiManager,
        private LeagueNormalizer $normalizer,
        private ApiMappingService $mappingService,
        private SyncLogService $logService
    ) {}

    public function sync(array $filters = []): array
    {
        if (empty($filters)) {
            throw new InvalidArgumentException(
                'League sync requires at least one API filter.'
            );
        }

        $provider = ApiProvider::query()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->where('slug', 'api_sports')
                    ->orWhere('slug', 'api-sports')
                    ->orWhere('is_primary', true);
            })
            ->orderByDesc('is_primary')
            ->firstOrFail();

        $log = $this->logService->start(
            $provider->id,
            'leagues',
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
            $api = $this->apiManager
                ->driver('api_sports');

            $result = $api->getLeagues($filters);

            if (! empty($result['errors'])) {
                throw new RuntimeException(
                    'API-SPORTS Error: ' .
                    json_encode($result['errors'])
                );
            }

            $items = data_get($result, 'response', []);

            $stats['fetched'] = count($items);

            $sport = Sport::firstOrCreate(
                ['slug' => 'football'],
                [
                    'name' => 'Football',
                    'is_active' => true,
                ]
            );

            foreach ($items as $item) {
                $normalized = $this->normalizer->normalize($item);

                if (empty($normalized['external_id']) ||
                    empty($normalized['name'])) {
                    $stats['skipped']++;
                    continue;
                }

                DB::transaction(function () use (
                    $normalized,
                    $provider,
                    $sport,
                    &$stats
                ) {
                    $countryId = $this->syncCountry(
                        $normalized['country']
                    );

                    $externalId = (string) $normalized['external_id'];

                    $existingId = $this->mappingService->findLocalId(
                        $provider->id,
                        'league',
                        $externalId
                    );

                    $league = League::updateOrCreate(
                        [
                            'sport_id' => $sport->id,
                            'slug' => Str::slug(
                                $normalized['name'] . '-' . $externalId
                            ),
                        ],
                        [
                            'country_id' => $countryId,
                            'name' => $normalized['name'],
                            'type' => strtolower(
                                $normalized['type'] ?? 'league'
                            ),
                            'logo_url' => $normalized['logo'],
                            'is_active' => true,
                        ]
                    );

                    $stats[$existingId ? 'updated' : 'created']++;

                    $this->mappingService->saveMapping(
                        $provider->id,
                        'league',
                        $league->id,
                        $externalId,
                        $normalized['name']
                    );

                    foreach ($normalized['seasons'] as $seasonData) {
                        if (empty($seasonData['year'])) {
                            continue;
                        }

                        $year = (string) $seasonData['year'];

                        $season = Season::updateOrCreate(
                            [
                                'league_id' => $league->id,
                                'name' => $year,
                            ],
                            [
                                'start_date' => $seasonData['start'],
                                'end_date' => $seasonData['end'],
                                'is_current' => $seasonData['current'] ?? false,
                            ]
                        );

                        $this->mappingService->saveMapping(
                            $provider->id,
                            'season',
                            $season->id,
                            $externalId . ':' . $year,
                            $normalized['name'] . ' ' . $year
                        );
                    }
                });
            }

            $this->logService->complete($log, $stats);

            return [
                'success' => true,
                'message' => 'League synchronization completed.',
                'statistics' => $stats,
                'sync_log_id' => $log->id,
            ];

        } catch (Throwable $exception) {
            $this->logService->fail($log, $exception);

            throw $exception;
        }
    }

    private function syncCountry(array $data): ?int
    {
        $name = $data['name'] ?? null;
        $code = strtoupper(trim($data['code'] ?? ''));

        if (empty($name) || strlen($code) !== 2) {
            return null;
        }

        $country = Country::withTrashed()
            ->where(function ($query) use ($name, $code) {
                $query->where('name', $name)
                    ->orWhere('code', $code);
            })
            ->first();

        if ($country) {
            if ($country->trashed()) {
                $country->restore();
            }

            $country->update([
                'name' => $name,
                'code' => $code,
                'flag_url' => $data['flag'] ?? null,
                'is_active' => true,
            ]);

            return $country->id;
        }

        return Country::create([
            'name' => $name,
            'code' => $code,
            'flag_url' => $data['flag'] ?? null,
            'is_active' => true,
        ])->id;
    }
}
