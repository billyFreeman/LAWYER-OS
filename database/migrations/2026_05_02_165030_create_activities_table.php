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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            
            $table->morphs('subject'); // creates subject_id, subject_type
            
            $table->string('action'); // e.g. created, updated, status_changed
            
            $table->json('properties')->nullable(); // JSON for before/after changes
            
            $table->timestamp('created_at')->useCurrent();
            // No updated_at needed for activity logs typically, but we can leave it out.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
