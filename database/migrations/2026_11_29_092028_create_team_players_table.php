<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_players', function (Blueprint $table) {
            $table->id();

            $table->foreignId('team_id')
                ->constrained('teams')
                ->cascadeOnDelete();

            $table->foreignId('player_id')
                ->constrained('players')
                ->cascadeOnDelete();

            $table->string('jersey_number', 20)->nullable();
            $table->string('position', 50)->nullable();
            $table->date('joined_at')->nullable();
            $table->date('left_at')->nullable();
            $table->boolean('is_captain')->default(false);

            $table->timestamps();

            $table->unique(['team_id', 'player_id']);
            $table->index(['team_id', 'is_captain']);
            $table->index('player_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_players');
    }
};
