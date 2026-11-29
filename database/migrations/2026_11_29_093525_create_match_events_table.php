<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            $table->foreignId('period_id')
                ->nullable()
                ->constrained('match_periods')
                ->nullOnDelete();

            $table->foreignId('participant_id')
                ->nullable()
                ->constrained('participants')
                ->nullOnDelete();

            $table->foreignId('player_id')
                ->nullable()
                ->constrained('players')
                ->nullOnDelete();

            // goal, card, point, substitution, penalty, etc.
            $table->string('event_type', 50);

            $table->unsignedInteger('minute')->nullable();
            $table->unsignedInteger('elapsed_seconds')->nullable();

            $table->timestampTz('occurred_at')->nullable();

            $table->text('description')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->index(['match_id', 'event_type']);
            $table->index(['match_id', 'occurred_at']);
            $table->index('participant_id');
            $table->index('player_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_events');
    }
};
