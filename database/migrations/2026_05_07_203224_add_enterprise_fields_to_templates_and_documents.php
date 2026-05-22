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
        Schema::table('document_templates', function (Blueprint $table) {
            $table->json('tags')->nullable()->after('version');
            $table->string('language')->default('en')->after('tags');
            $table->string('jurisdiction')->nullable()->after('language');
            $table->json('placeholders')->nullable()->after('jurisdiction');
        });

        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'generated_snapshot')) {
                $table->renameColumn('generated_snapshot', 'rendered_content');
            } else {
                $table->longText('rendered_content')->nullable()->after('template_version');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_templates', function (Blueprint $table) {
            $table->dropColumn(['tags', 'language', 'jurisdiction', 'placeholders']);
        });

        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'rendered_content')) {
                $table->renameColumn('rendered_content', 'generated_snapshot');
            }
        });
    }
};
