<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('country_id')
                ->nullable()
                ->constrained('countries')
                ->nullOnDelete();

            // team or player
            $table->string('type', 20);

            $table->string('name', 150);
            $table->string('slug', 180);
            $table->string('short_name', 50)->nullable();
            $table->string('image_url')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['type', 'slug']);
            $table->index(['type', 'is_active']);
            $table->index('country_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
