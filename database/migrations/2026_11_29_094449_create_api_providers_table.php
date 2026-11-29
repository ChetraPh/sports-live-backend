<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_providers', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->string('slug', 120)->unique();

            $table->string('base_url');
            $table->string('documentation_url')->nullable();

            // Name of the environment variable, not the API secret
            $table->string('api_key_env')->nullable();

            $table->string('auth_type', 30)->default('api_key');

            $table->unsignedInteger('rate_limit')->nullable();

            $table->string('status', 30)->default('active');

            $table->boolean('is_primary')->default(false);

            $table->jsonb('supported_sports')->nullable();
            $table->jsonb('settings')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_providers');
    }
};
