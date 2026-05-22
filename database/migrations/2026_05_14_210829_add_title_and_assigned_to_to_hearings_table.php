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
        Schema::table('hearings', function (Blueprint $table) {
            $table->string('title')->after('case_id')->nullable();
            $table->foreignId('assigned_to')->after('created_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->index(['tenant_id', 'assigned_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hearings', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
            $table->dropColumn(['title', 'assigned_to']);
        });
    }
};
