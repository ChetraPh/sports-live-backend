<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->uuid('notification_id')->nullable();

            $table->string('channel', 20);

            // pending, sent, failed
            $table->string('status', 20)->default('pending');

            $table->string('provider', 50)->nullable();

            $table->text('error_message')->nullable();

            $table->timestampTz('sent_at')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();

            $table->foreign('notification_id')
                ->references('id')
                ->on('notifications')
                ->nullOnDelete();

            $table->index(['user_id', 'status']);
            $table->index(['channel', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
