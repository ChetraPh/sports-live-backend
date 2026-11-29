<?php

namespace App\Services\SportsApi\Support;

use App\Models\ApiMapping;
use Illuminate\Support\Facades\DB;

class ApiMappingService
{
    public function findLocalId(
        int $providerId,
        string $entityType,
        string $externalId
    ): ?int {
        $mapping = ApiMapping::query()
            ->where('api_provider_id', $providerId)
            ->where('entity_type', $entityType)
            ->where('external_id', $externalId)
            ->first();

        return $mapping ? (int) $mapping->local_id : null;
    }

    public function findExternalId(
        int $providerId,
        string $entityType,
        int $localId
    ): ?string {
        return ApiMapping::query()
            ->where('api_provider_id', $providerId)
            ->where('entity_type', $entityType)
            ->where('local_id', $localId)
            ->value('external_id');
    }

    public function saveMapping(
        int $providerId,
        string $entityType,
        int $localId,
        string $externalId,
        ?string $externalName = null,
        array $metadata = []
    ): ApiMapping {
        return DB::transaction(function () use (
            $providerId,
            $entityType,
            $localId,
            $externalId,
            $externalName,
            $metadata
        ) {
            $mapping = ApiMapping::query()
                ->where('api_provider_id', $providerId)
                ->where('entity_type', $entityType)
                ->where(function ($query) use ($localId, $externalId) {
                    $query->where('external_id', $externalId)
                        ->orWhere('local_id', $localId);
                })
                ->lockForUpdate()
                ->first();

            if ($mapping) {
                $mapping->update([
                    'local_id' => $localId,
                    'external_id' => $externalId,
                    'external_name' => $externalName,
                    'metadata' => $metadata,
                    'last_synced_at' => now(),
                ]);

                return $mapping->refresh();
            }

            return ApiMapping::create([
                'api_provider_id' => $providerId,
                'entity_type' => $entityType,
                'local_id' => $localId,
                'external_id' => $externalId,
                'external_name' => $externalName,
                'metadata' => $metadata,
                'last_synced_at' => now(),
            ]);
        });
    }
}
