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
        Schema::create('document_signature_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('signature_request_id')->nullable()->constrained('signature_requests')->onDelete('set null');
            
            $table->string('event_type'); // created, viewed, otp_sent, otp_verified, signed, rejected, downloaded, verified
            
            $table->string('actor_name')->nullable();
            $table->string('actor_email')->nullable();
            
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            
            $table->json('metadata')->nullable();
            $table->timestamp('created_at');

            $table->index('tenant_id');
            $table->index('document_id');
            $table->index('event_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_signature_events');
    }
};
