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
        Schema::create('case_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('expense_id')->constrained()->cascadeOnDelete();
            
            $table->decimal('allocated_amount', 12, 2);
            $table->boolean('is_recoverable')->default(false);
            $table->decimal('recoverable_amount', 12, 2)->nullable();
            
            $table->string('recovery_status')->default('pending'); // pending, partially_recovered, recovered, waived
            
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance and isolation
            $table->index('tenant_id');
            $table->index('case_id');
            $table->index('expense_id');
            $table->index('recovery_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_expenses');
    }
};
