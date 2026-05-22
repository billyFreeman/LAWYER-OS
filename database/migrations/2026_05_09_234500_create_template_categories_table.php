<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_ar');
            $table->string('name_fr')->nullable();
            $table->string('name_en')->nullable();
            $table->string('icon')->nullable();
            $table->text('description')->nullable();
            $table->string('color')->nullable();
            $table->integer('sort_order')->default(0);
            $table->json('required_placeholders')->nullable();
            $table->boolean('is_system')->default(true);
            $table->timestamps();
        });

        Schema::table('document_templates', function (Blueprint $table) {
            $table->foreignId('template_category_id')->nullable()->after('id')->constrained('template_categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('document_templates', function (Blueprint $table) {
            $table->dropForeign(['template_category_id']);
            $table->dropColumn('template_category_id');
        });
        Schema::dropIfExists('template_categories');
    }
};
