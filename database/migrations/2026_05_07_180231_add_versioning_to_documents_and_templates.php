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
            $table->integer('version')->default(1)->after('category');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->integer('template_version')->nullable()->after('template_id');
            $table->longText('generated_snapshot')->nullable()->after('template_version');
        });
    }

    public function down(): void
    {
        Schema::table('document_templates', function (Blueprint $table) {
            $table->dropColumn('version');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['template_version', 'generated_snapshot']);
        });
    }
};
