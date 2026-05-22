<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // 🏢 Tenant Isolation (mandatory)
            $table->unsignedBigInteger('tenant_id');

            // 🔗 Source Reference (polymorphic pointer to origin model)
            $table->string('source_type')->default('reminder');
            // hearing | case_event | task | meeting | billing | signature | reminder | deadline
            $table->unsignedBigInteger('source_id')->nullable();

            // ⚖️ Case & Assignment
            $table->unsignedBigInteger('case_id')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();

            // 📝 Core Fields
            $table->string('title');
            $table->text('description')->nullable();

            // 📅 Temporal
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();
            $table->boolean('all_day')->default(false);

            // 🎯 Priority & Display
            $table->string('priority')->default('normal');
            // low | normal | high | urgent
            $table->string('color', 20)->nullable();
            $table->string('icon', 50)->nullable();
            $table->string('status', 50)->nullable();

            // 🧠 AI-Ready Metadata
            $table->json('metadata')->nullable();

            // 🔔 Notification Tracking
            $table->dateTime('reminder_sent_at')->nullable();

            // ✅ Completion
            $table->dateTime('completed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // ──────────────────────────────
            // Performance Indexes
            // ──────────────────────────────

            // Primary query: tenant scoped date range (most common)
            $table->index(['tenant_id', 'start_at'], 'cal_tenant_start_idx');

            // Filter by type within tenant
            $table->index(['tenant_id', 'source_type'], 'cal_tenant_type_idx');

            // Case timeline sync
            $table->index(['case_id', 'start_at'], 'cal_case_start_idx');

            // Lawyer schedule
            $table->index(['assigned_to', 'start_at'], 'cal_assigned_start_idx');

            // Priority board
            $table->index(['tenant_id', 'priority'], 'cal_tenant_priority_idx');

            // Source deduplication
            $table->index(['source_type', 'source_id'], 'cal_source_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_events');
    }
};
