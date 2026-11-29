<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_officials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            $table->foreignId('country_id')
                ->nullable()
                ->constrained('countries')
                ->nullOnDelete();

            $table->string('name', 150);

            // referee, umpire, assistant_referee, judge
            $table->string('role', 50);

            $table->string('photo_url')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->index(['match_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_officials');
    }
};
