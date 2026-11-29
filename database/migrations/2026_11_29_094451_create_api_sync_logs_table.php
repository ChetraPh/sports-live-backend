<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_sync_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('api_provider_id')
                ->nullable()
                ->constrained('api_providers')
                ->nullOnDelete();

            // matches, teams, players, leagues, standings
            $table->string('entity_type', 50);

            // manual, scheduled, webhook
            $table->string('sync_type', 30)->default('scheduled');

            // pending, running, completed, failed
            $table->string('status', 30)->default('pending');

            $table->unsignedInteger('records_fetched')->default(0);
            $table->unsignedInteger('records_created')->default(0);
            $table->unsignedInteger('records_updated')->default(0);
            $table->unsignedInteger('records_skipped')->default(0);

            $table->text('error_message')->nullable();

            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();

            $table->unsignedInteger('duration_ms')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->index(['api_provider_id', 'status']);
            $table->index(['entity_type', 'created_at']);
            $table->index('started_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_sync_logs');
    }
};
