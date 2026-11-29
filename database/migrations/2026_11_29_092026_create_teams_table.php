<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();

            $table->foreignId('participant_id')
                ->unique()
                ->constrained('participants')
                ->cascadeOnDelete();

            $table->string('founded_year', 10)->nullable();
            $table->string('stadium_name')->nullable();
            $table->string('website')->nullable();
            $table->string('coach_name')->nullable();
            $table->jsonb('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
