<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiRequestLog extends Model
{
    protected $table = 'api_requests_logs';

    protected $fillable = [
        'api_provider_id',
        'api_sync_log_id',
        'endpoint',
        'method',
        'http_status',
        'status',
        'duration_ms',
        'request_data',
        'response_data',
        'error_message',
        'requested_at',
    ];

    protected function casts(): array
    {
        return [
            'http_status' => 'integer',
            'duration_ms' => 'integer',
            'request_data' => 'array',
            'response_data' => 'array',
            'requested_at' => 'datetime',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ApiProvider::class, 'api_provider_id');
    }

    public function syncLog(): BelongsTo
    {
        return $this->belongsTo(
            ApiSyncLog::class,
            'api_sync_log_id'
        );
    }
}
