<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_periods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('period_number');

            // half, quarter, set, round, period
            $table->string('period_type', 30);

            $table->string('name', 100)->nullable();

            // pending, live, finished
            $table->string('status', 30)->default('pending');

            $table->jsonb('score')->nullable();

            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('ended_at')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->unique(['match_id', 'period_number']);
            $table->index(['match_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_periods');
    }
};
