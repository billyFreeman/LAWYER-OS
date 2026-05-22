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
        Schema::table('clients', function (Blueprint $table) {
            $table->string('cin')->nullable()->after('type');
            $table->string('rc')->nullable()->after('cin');
            $table->string('patent')->nullable()->after('rc');
            $table->string('cnss_number')->nullable()->after('patent');

            // Unique constraints scoped to tenant
            $table->unique(['tenant_id', 'cin']);
            $table->unique(['tenant_id', 'rc']);

            // Simple indexes for fast searching
            $table->index('cin');
            $table->index('rc');
            $table->index('cnss_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'cin']);
            $table->dropUnique(['tenant_id', 'rc']);
            
            $table->dropIndex(['cin']);
            $table->dropIndex(['rc']);
            $table->dropIndex(['cnss_number']);

            $table->dropColumn(['cin', 'rc', 'patent', 'cnss_number']);
        });
    }
};
