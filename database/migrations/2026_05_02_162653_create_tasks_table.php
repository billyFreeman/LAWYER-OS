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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            
            // Nullable: Task can be unassigned, or assigned to a user
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            
            // The user who assigned/created the task
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            
            // Nullable: Task can be related to a case, or just a standalone task
            $table->foreignId('case_id')->nullable()->constrained('cases')->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'overdue'])->default('pending');

            $table->timestamp('due_date')->nullable();
            $table->timestamp('last_reminded_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
