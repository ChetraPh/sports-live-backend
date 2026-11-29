<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiSyncLog extends Model
{
    protected $fillable = [
        'api_provider_id',
        'entity_type',
        'sync_type',
        'status',
        'records_fetched',
        'records_created',
        'records_updated',
        'records_skipped',
        'error_message',
        'started_at',
        'completed_at',
        'duration_ms',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'records_fetched' => 'integer',
            'records_created' => 'integer',
            'records_updated' => 'integer',
            'records_skipped' => 'integer',
            'duration_ms' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ApiProvider::class, 'api_provider_id');
    }

    public function requestLogs(): HasMany
    {
        return $this->hasMany(ApiRequestLog::class);
    }
}
