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
        Schema::table('documents', function (Blueprint $table) {
            $table->string('ai_processing_status')->default('pending')->after('disk');
            $table->timestamp('ai_processed_at')->nullable()->after('ai_processing_status');
            $table->timestamp('ai_failed_at')->nullable()->after('ai_processed_at');
            $table->text('ai_error_message')->nullable()->after('ai_failed_at');
            $table->decimal('ai_confidence_score', 5, 2)->nullable()->after('ai_error_message');
            
            $table->index('ai_processing_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['ai_processing_status']);
            $table->dropColumn([
                'ai_processing_status',
                'ai_processed_at',
                'ai_failed_at',
                'ai_error_message',
                'ai_confidence_score'
            ]);
        });
    }
};
