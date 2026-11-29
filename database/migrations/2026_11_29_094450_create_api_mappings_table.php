<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_mappings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('api_provider_id')
                ->constrained('api_providers')
                ->cascadeOnDelete();

            // match, team, player, league, season, etc.
            $table->string('entity_type', 50);

            // Local database record ID
            $table->unsignedBigInteger('local_id');

            // ID received from external API
            $table->string('external_id', 150);

            $table->string('external_name')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestampTz('last_synced_at')->nullable();

            $table->timestamps();

            $table->unique([
                'api_provider_id',
                'entity_type',
                'external_id'
            ], 'api_mapping_external_unique');

            $table->unique([
                'api_provider_id',
                'entity_type',
                'local_id'
            ], 'api_mapping_local_unique');

            $table->index(['entity_type', 'local_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_mappings');
    }
};
