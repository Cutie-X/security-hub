<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // User who performed the action (nullable for guests or failed logins)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            // Event type (login_success, login_failed, profile_update, etc.)
            $table->string('event_type');

            // Human-readable description
            $table->text('description')->nullable();

            // IP address (supports IPv4 and IPv6)
            $table->string('ip_address', 45);

            // Browser and operating system information
            $table->text('user_agent')->nullable();

            // URL visited
            $table->string('url')->nullable();

            // HTTP method (GET, POST, PUT, DELETE)
            $table->string('method', 10)->nullable();

            // Risk level
            $table->enum('severity', ['low', 'medium', 'high'])
                  ->default('low');

            $table->timestamps();

            // Indexes for faster searching
            $table->index('event_type');
            $table->index('ip_address');
            $table->index('severity');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};