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
        Schema::create('case_ai_summaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('legal_case_id');
            $table->unsignedBigInteger('generated_by')->nullable();
            
            // State Machine
            $table->string('status')->default('pending'); // pending, processing, completed, failed, stale
            $table->boolean('is_stale')->default(false);
            $table->text('failure_reason')->nullable();
            $table->timestamp('last_generated_at')->nullable();
            
            // AI Metadata
            $table->string('provider')->nullable();
            $table->string('model')->nullable();
            $table->string('summary_type')->default('general');
            
            // Content & Hash
            $table->longText('summary_content')->nullable();
            $table->string('source_hash')->index();
            $table->integer('document_count')->default(0);
            
            // Cost & Observability
            $table->integer('tokens_used')->default(0);
            $table->decimal('cost', 10, 4)->default(0);
            $table->string('language')->default('ar');
            
            // Versioning
            $table->integer('version')->default(1);
            $table->boolean('is_latest')->default(false);
            
            // Timestamps
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('tenant_id');
            $table->index('legal_case_id');
            $table->index('status');
            $table->index('is_latest');
            
            // Foreign Keys (if applicable, though depending on the system we might just use integers for soft deleting cases)
            // $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_ai_summaries');
    }
};
