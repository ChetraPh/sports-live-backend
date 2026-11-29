<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiProvider extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'base_url',
        'documentation_url',
        'api_key_env',
        'auth_type',
        'rate_limit',
        'status',
        'is_primary',
        'supported_sports',
        'settings',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'supported_sports' => 'array',
            'settings' => 'array',
            'rate_limit' => 'integer',
        ];
    }

    public function mappings(): HasMany
    {
        return $this->hasMany(ApiMapping::class);
    }

    public function syncLogs(): HasMany
    {
        return $this->hasMany(ApiSyncLog::class);
    }

    public function requestLogs(): HasMany
    {
        return $this->hasMany(ApiRequestLog::class);
    }
}
