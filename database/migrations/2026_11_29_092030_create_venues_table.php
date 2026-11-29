<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();

            $table->foreignId('country_id')
                ->nullable()
                ->constrained('countries')
                ->nullOnDelete();

            $table->string('name', 150);
            $table->string('city', 100)->nullable();
            $table->string('address')->nullable();
            $table->string('venue_type', 50)->nullable();
            $table->integer('capacity')->nullable();
            $table->string('surface', 50)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->jsonb('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('country_id');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
