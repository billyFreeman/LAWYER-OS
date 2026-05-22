<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Case Billings Table
        Schema::create('case_billings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            
            // Numbering Engine
            $table->string('invoice_number');
            $table->string('prefix')->nullable();
            $table->integer('sequence_number');
            $table->string('fiscal_year', 4)->nullable();

            $table->string('title');
            $table->text('description')->nullable();

            // Financials
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_rate', 5, 2)->nullable();
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2);
            $table->string('currency', 3)->default('MAD');

            $table->string('status')->default('draft'); // Enum: CaseBillingStatus
            
            $table->date('due_date')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metadata')->nullable(); // For trust accounting prep

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'invoice_number']);
            $table->index(['tenant_id', 'status']);
            $table->index(['case_id', 'status']);
            $table->index('due_date');
        });

        // 2. Case Billing Items Table
        Schema::create('case_billing_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_id')->constrained('case_billings')->cascadeOnDelete();
            $table->string('type'); // Enum: CaseBillingItemType
            $table->string('description');
            $table->decimal('quantity', 10, 2)->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total', 12, 2);

            // Procedural Links
            $table->foreignId('related_expense_id')->nullable()->constrained('case_expenses')->nullOnDelete();
            $table->foreignId('hearing_id')->nullable()->constrained('hearings')->nullOnDelete();
            $table->foreignId('case_event_id')->nullable()->constrained('case_events')->nullOnDelete();

            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        // 3. Case Billing Payments Table
        Schema::create('case_billing_payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('payment_reference_uuid')->unique();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('billing_id')->constrained('case_billings')->cascadeOnDelete();
            
            $table->decimal('amount', 12, 2);
            $table->string('payment_method'); // Enum: CaseBillingPaymentMethod
            $table->date('payment_date');
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metadata')->nullable(); // For receipts, cheques, etc.
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_billing_payments');
        Schema::dropIfExists('case_billing_items');
        Schema::dropIfExists('case_billings');
    }
};
