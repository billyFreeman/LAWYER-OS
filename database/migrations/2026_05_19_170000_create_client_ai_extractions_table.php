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
        Schema::create('client_ai_extractions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('session_uuid')->index();
            $table->json('uploaded_files'); // Array of private storage paths
            $table->json('extracted_payload')->nullable(); // Raw intermediate structured data
            $table->json('merged_payload')->nullable(); // Unified approved suggestions list
            $table->float('confidence_score')->default(100.0);
            $table->string('extraction_type')->default('cin'); // cin, rc, patent, cnss, passport, contract, etc.
            $table->string('processing_status')->default('pending'); // pending, processing, completed, failed
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'processing_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_ai_extractions');
    }
};
