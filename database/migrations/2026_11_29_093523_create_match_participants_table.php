<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_participants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            $table->foreignId('participant_id')
                ->constrained('participants')
                ->restrictOnDelete();

            // home, away, competitor
            $table->string('side', 20)->default('competitor');

            $table->unsignedSmallInteger('sort_order')->default(1);

            $table->jsonb('score')->nullable();

            $table->string('result', 20)->nullable();

            $table->boolean('is_winner')->default(false);

            $table->timestamps();

            $table->unique(['match_id', 'participant_id']);
            $table->index(['match_id', 'side']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_participants');
    }
};
