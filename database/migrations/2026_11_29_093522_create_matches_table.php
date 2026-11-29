<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sport_id')
                ->constrained('sports')
                ->restrictOnDelete();

            $table->foreignId('league_id')
                ->nullable()
                ->constrained('leagues')
                ->nullOnDelete();

            $table->foreignId('season_id')
                ->nullable()
                ->constrained('seasons')
                ->nullOnDelete();

            $table->foreignId('venue_id')
                ->nullable()
                ->constrained('venues')
                ->nullOnDelete();

            $table->string('name')->nullable();
            $table->string('round', 100)->nullable();
            $table->string('stage', 100)->nullable();

            // scheduled, live, finished, postponed, cancelled
            $table->string('status', 30)->default('scheduled');

            // Sport-specific score data
            $table->jsonb('score')->nullable();

            // Live clock information
            $table->jsonb('clock')->nullable();

            $table->timestampTz('starts_at')->nullable();
            $table->timestampTz('ended_at')->nullable();

            $table->boolean('is_neutral')->default(false);
            $table->boolean('is_featured')->default(false);

            $table->jsonb('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['sport_id', 'status']);
            $table->index(['league_id', 'starts_at']);
            $table->index(['season_id', 'starts_at']);
            $table->index('starts_at');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
