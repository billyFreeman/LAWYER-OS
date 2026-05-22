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
        Schema::create('signature_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade');
            
            $table->string('signer_name');
            $table->string('signer_email')->nullable();
            $table->string('signer_phone')->nullable();
            $table->integer('signer_order')->default(1);
            
            $table->string('token')->unique();
            $table->string('verification_method')->default('email'); // email, otp_sms, internal_user
            
            $table->string('status')->default('pending'); // pending, viewed, signed, rejected, expired
            
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tenant_id');
            $table->index('token');
            $table->index('status');
            $table->index('document_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signature_requests');
    }
};
