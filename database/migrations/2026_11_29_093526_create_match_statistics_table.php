<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_statistics', function (Blueprint $table) {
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

            $table->string('metric_key', 100);
            $table->string('metric_name', 150);

            $table->decimal('metric_value', 15, 4)->nullable();

            $table->string('metric_unit', 30)->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->index(['match_id', 'metric_key']);
            $table->index(['participant_id', 'metric_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_statistics');
    }
};
