<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('monthly_price', 10, 2)->default(0);
            $table->decimal('yearly_price', 10, 2)->default(0);
            $table->unsignedInteger('lawyer_limit')->nullable()->comment('null = unlimited');
            $table->unsignedInteger('case_limit')->nullable()->comment('null = unlimited');
            $table->unsignedInteger('storage_limit_mb')->nullable()->comment('null = unlimited');
            $table->unsignedInteger('document_generation_limit')->nullable()->comment('null = unlimited');
            $table->unsignedInteger('ai_generation_limit')->nullable()->comment('null = unlimited');
            $table->json('features')->nullable()->comment('Dynamic feature flags JSON');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_public')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('is_active');
            $table->index('is_public');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
