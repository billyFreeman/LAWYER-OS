<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('MAD');
            $table->date('expense_date');
            $table->string('payment_method', 30)->nullable(); // cash|bank_transfer|cheque|credit_card|other
            $table->string('vendor_name')->nullable();
            $table->string('receipt_path')->nullable();       // private disk path
            $table->string('status', 20)->default('pending'); // paid|pending|reimbursed
            $table->boolean('is_tax_deductible')->default(false);
            $table->json('metadata')->nullable();

            $table->softDeletes();
            $table->timestamps();

            // ── Indexes ───────────────────────────────────────
            $table->index('tenant_id');
            $table->index('expense_date');
            $table->index('status');
            $table->index(['tenant_id', 'expense_date']); // composite for date-range queries
            $table->index(['tenant_id', 'status']);        // composite for filtered lists
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
