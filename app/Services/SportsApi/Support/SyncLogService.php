<?php

namespace App\Services\SportsApi\Support;

use App\Models\ApiSyncLog;
use Throwable;

class SyncLogService
{
    /**
     * Start a new synchronization log.
     */
    public function start(
        ?int $providerId,
        string $entityType,
        string $syncType = 'manual',
        array $metadata = []
    ): ApiSyncLog {
        return ApiSyncLog::create([
            'api_provider_id' => $providerId,
            'entity_type' => $entityType,
            'sync_type' => $syncType,
            'status' => 'running',

            'records_fetched' => 0,
            'records_created' => 0,
            'records_updated' => 0,
            'records_skipped' => 0,

            'started_at' => now(),
            'metadata' => $metadata,
        ]);
    }

    /**
     * Complete synchronization successfully.
     */
    public function complete(
        ApiSyncLog $log,
        array $statistics = []
    ): ApiSyncLog {
        $duration = $log->started_at
            ? (int) round(
                $log->started_at->diffInMilliseconds(now())
            )
            : null;

        $log->update([
            'status' => 'completed',

            'records_fetched' => (int) (
                $statistics['fetched'] ?? 0
            ),

            'records_created' => (int) (
                $statistics['created'] ?? 0
            ),

            'records_updated' => (int) (
                $statistics['updated'] ?? 0
            ),

            'records_skipped' => (int) (
                $statistics['skipped'] ?? 0
            ),

            'completed_at' => now(),
            'duration_ms' => $duration,
            'error_message' => null,
        ]);

        return $log->refresh();
    }

    /**
     * Mark synchronization as failed.
     */
    public function fail(
        ApiSyncLog $log,
        Throwable $exception
    ): ApiSyncLog {
        $duration = $log->started_at
            ? (int) round(
                $log->started_at->diffInMilliseconds(now())
            )
            : null;

        $log->update([
            'status' => 'failed',
            'error_message' => $exception->getMessage(),
            'completed_at' => now(),
            'duration_ms' => $duration,
        ]);

        return $log->refresh();
    }
}
