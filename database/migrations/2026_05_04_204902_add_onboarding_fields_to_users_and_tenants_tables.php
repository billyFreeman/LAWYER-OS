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
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('bar_number')->nullable()->after('name');
            $table->string('verification_status')->default('pending')->after('bar_number');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_firm_owner')->default(false)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['bar_number', 'verification_status']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_firm_owner');
        });
    }
};
