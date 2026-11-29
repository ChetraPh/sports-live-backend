<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seasons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('league_id')
                ->constrained('leagues')
                ->cascadeOnDelete();

            $table->string('name', 100);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['league_id', 'name']);
            $table->index(['league_id', 'is_current']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seasons');
    }
};
