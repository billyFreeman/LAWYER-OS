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
        Schema::create('ai_decision_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('document_id')->constrained('documents')->onDelete('cascade');
            
            $table->string('feature'); // e.g., 'cin_onboard', 'judgment_confirm'
            $table->json('original_ai_payload')->nullable();
            $table->json('approved_payload')->nullable();
            $table->json('rejected_payload')->nullable();
            $table->json('confidence_data')->nullable();
            $table->string('action_type'); // e.g., 'approved', 'rejected', 'edited_approved'
            $table->string('ip_address')->nullable();
            
            $table->timestamp('created_at')->useCurrent();
            
            $table->index(['tenant_id', 'document_id']);
            $table->index('feature');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_decision_audits');
    }
};
