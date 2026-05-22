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
            $table->string('avatar_path')->nullable()->after('patent');
            $table->string('cin_front_path')->nullable()->after('avatar_path');
            $table->string('cin_back_path')->nullable()->after('cin_front_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['avatar_path', 'cin_front_path', 'cin_back_path']);
        });
    }
};
