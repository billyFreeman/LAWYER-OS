<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_briefings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('tenant_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            $table->date('briefing_date');
            $table->json('payload'); // Full structured briefing snapshot
            $table->json('priority_summary')->nullable(); // High-level urgency counts
            
            $table->datetime('generated_at');
            $table->string('delivery_status')->default('generated'); // BriefingDeliveryStatus
            $table->datetime('viewed_at')->nullable();
            
            $table->json('delivery_channels')->nullable(); // Metadata for multi-channel delivery
            
            $table->timestamps();
            $table->softDeletes();

            // Optimal indexing for daily operations
            $table->index(['tenant_id', 'briefing_date']);
            $table->index(['user_id', 'briefing_date']);
            $table->index('delivery_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_briefings');
    }
};
