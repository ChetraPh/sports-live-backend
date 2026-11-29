<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('season_id')
                ->constrained('seasons')
                ->cascadeOnDelete();

            $table->foreignId('participant_id')
                ->constrained('participants')
                ->restrictOnDelete();

            $table->string('group_name', 50)->default('');

            $table->unsignedSmallInteger('position')->nullable();

            $table->unsignedInteger('played')->default(0);
            $table->unsignedInteger('won')->default(0);
            $table->unsignedInteger('drawn')->default(0);
            $table->unsignedInteger('lost')->default(0);

            $table->integer('points_for')->default(0);
            $table->integer('points_against')->default(0);

            $table->integer('points')->default(0);

            $table->jsonb('form')->nullable();
            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->unique([
                'season_id',
                'participant_id',
                'group_name'
            ]);

            $table->index(['season_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standings');
    }
};
