<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->string('metric')
                ->comment('documents_generated, ai_requests, storage_used, lawyers_count, cases_count');
            $table->unsignedInteger('used')->default(0);
            $table->timestamp('reset_at')->nullable()->comment('Next reset date for cyclic metrics');
            $table->timestamps();

            // Enforce one usage record per metric per subscription per tenant
            $table->unique(['tenant_id', 'subscription_id', 'metric'], 'unique_usage_per_metric');
            $table->index('tenant_id');
            $table->index('metric');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_usages');
    }
};
