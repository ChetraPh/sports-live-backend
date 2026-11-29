<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_lineups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            // Team or individual participant
            $table->foreignId('participant_id')
                ->constrained('participants')
                ->restrictOnDelete();

            $table->foreignId('player_id')
                ->constrained('players')
                ->restrictOnDelete();

            // starter, substitute, reserve
            $table->string('role', 30)->default('starter');

            $table->string('position', 50)->nullable();
            $table->string('jersey_number', 20)->nullable();

            $table->boolean('is_captain')->default(false);

            $table->timestampTz('entered_at')->nullable();
            $table->timestampTz('exited_at')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->unique(['match_id', 'player_id']);
            $table->index(['match_id', 'participant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_lineups');
    }
};
