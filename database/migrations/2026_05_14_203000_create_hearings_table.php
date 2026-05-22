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
        Schema::create('hearings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('court_id')->nullable()->constrained('courts')->nullOnDelete();
            
            $table->string('hearing_type'); // Enum: HearingType
            $table->string('status')->default('scheduled'); // Enum: HearingStatus
            $table->string('outcome_type')->nullable(); // Enum: HearingOutcomeType
            
            $table->datetime('hearing_date');
            $table->datetime('next_hearing_date')->nullable();
            
            $table->datetime('deadline_date')->nullable();
            $table->string('deadline_type')->nullable();

            $table->string('courtroom')->nullable();
            $table->string('judge_name')->nullable();
            $table->string('clerk_name')->nullable();
            
            $table->text('result')->nullable();
            $table->longText('judgment_summary')->nullable();
            $table->longText('procedural_notes')->nullable();
            $table->text('postponement_reason')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('tenant_id');
            $table->index('case_id');
            $table->index('hearing_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hearings');
    }
};
