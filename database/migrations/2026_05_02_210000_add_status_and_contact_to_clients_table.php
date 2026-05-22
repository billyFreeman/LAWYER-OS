<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->enum('status', ['active', 'pending', 'archived'])->default('active')->after('type');
            $table->string('primary_contact')->nullable()->after('status'); // For corporate: CEO name, etc.
            $table->string('industry')->nullable()->after('primary_contact'); // Hospitality, Tech, etc.
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['status', 'primary_contact', 'industry']);
        });
    }
};
