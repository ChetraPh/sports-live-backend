<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_requests_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('api_provider_id')
                ->nullable()
                ->constrained('api_providers')
                ->nullOnDelete();

            $table->foreignId('api_sync_log_id')
                ->nullable()
                ->constrained('api_sync_logs')
                ->nullOnDelete();

            $table->string('endpoint', 500);

            // GET, POST, PUT, DELETE
            $table->string('method', 10)->default('GET');

            $table->unsignedSmallInteger('http_status')->nullable();

            // success, failed, timeout
            $table->string('status', 30)->default('success');

            $table->unsignedInteger('duration_ms')->nullable();

            $table->jsonb('request_data')->nullable();
            $table->jsonb('response_data')->nullable();

            $table->text('error_message')->nullable();

            $table->timestampTz('requested_at')->nullable();

            $table->timestamps();

            $table->index(['api_provider_id', 'status']);
            $table->index(['http_status', 'created_at']);
            $table->index('requested_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_requests_logs');
    }
};
