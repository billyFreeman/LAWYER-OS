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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('case_id')->constrained('cases')->onDelete('cascade');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->string('name');
            $table->string('original_name')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('size')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('disk')->default('public');

            // Generation & Template Support
            $table->boolean('is_generated')->default(false);
            $table->foreignId('template_id')->nullable()->constrained('document_templates')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();

            // Performance & Search Indexes
            $table->index(['tenant_id', 'case_id']);
            $table->index('is_generated');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
