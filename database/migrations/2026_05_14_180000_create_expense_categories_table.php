<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            // nullable: system categories (is_system=true) have null tenant_id
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->string('name');
            $table->string('color', 20)->nullable()->default('#64748B');
            $table->string('icon', 60)->nullable()->default('category');
            $table->boolean('is_system')->default(false);
            $table->timestamps();

            // ── Indexes ────────────────────────────────────────
            $table->index('tenant_id');
            $table->index('is_system');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_categories');
    }
};
