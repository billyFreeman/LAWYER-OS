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
        Schema::create('document_signatures', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('signature_request_id')->nullable()->constrained('signature_requests')->onDelete('set null');
            $table->foreignId('signed_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('signer_name');
            $table->string('signer_email')->nullable();
            $table->string('signature_type')->default('drawn'); // drawn, uploaded, typed
            $table->string('signature_path')->nullable(); // path to signature image
            $table->string('signed_pdf_path'); // path to the final signed PDF
            $table->string('signature_hash'); // SHA256 of the signed PDF
            
            $table->timestamp('signed_at');
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_fingerprint')->nullable();
            $table->json('geo_data')->nullable();
            
            $table->string('verification_code')->nullable(); // verification proof (OTP/Token)
            $table->string('verification_method')->nullable();
            
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index('tenant_id');
            $table->index('document_id');
            $table->index('signature_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_signatures');
    }
};
