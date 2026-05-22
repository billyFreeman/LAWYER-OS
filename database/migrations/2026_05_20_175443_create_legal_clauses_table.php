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
        Schema::create('legal_clauses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->string('type')->index(); // e.g. contract, complaint
            $table->string('category')->index(); // e.g. force_majeure, payment_terms
            $table->string('language')->default('ar');
            $table->text('clause_content');
            $table->json('tags')->nullable();
            $table->string('jurisdiction')->default('Morocco');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_clauses');
    }
};
