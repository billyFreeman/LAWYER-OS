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
        Schema::create('case_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('key');
            $table->enum('type', ['text', 'rich_text', 'date', 'json', 'number', 'boolean'])->default('text');
            $table->longText('value')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['case_id', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_fields');
    }
};
