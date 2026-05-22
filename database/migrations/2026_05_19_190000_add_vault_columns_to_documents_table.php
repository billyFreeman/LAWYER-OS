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
            $table->boolean('is_starred')->default(false)->after('ai_confidence_score');
            $table->boolean('is_confidential')->default(false)->after('is_starred');
            $table->string('ocr_status')->default('pending')->after('is_confidential');
            $table->text('ai_summary')->nullable()->after('ocr_status');
            $table->json('extracted_deadlines')->nullable()->after('ai_summary');
            $table->json('tags')->nullable()->after('extracted_deadlines');
            $table->string('preview_image_path')->nullable()->after('tags');

            $table->index('is_starred');
            $table->index('is_confidential');
            $table->index('ocr_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['is_starred']);
            $table->dropIndex(['is_confidential']);
            $table->dropIndex(['ocr_status']);
            
            $table->dropColumn([
                'is_starred',
                'is_confidential',
                'ocr_status',
                'ai_summary',
                'extracted_deadlines',
                'tags',
                'preview_image_path',
            ]);
        });
    }
};
