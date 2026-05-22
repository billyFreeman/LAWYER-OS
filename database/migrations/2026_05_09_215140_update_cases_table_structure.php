<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
            $table->foreignId('court_id')->nullable()->after('client_id');
        });

        // Populate existing cases with UUIDs
        $cases = DB::table('cases')->whereNull('uuid')->get();
        foreach ($cases as $case) {
            DB::table('cases')->where('id', $case->id)->update(['uuid' => (string) Str::uuid()]);
        }

        Schema::table('cases', function (Blueprint $table) {
            $table->unique('uuid');
            $table->string('status')->default('draft')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->string('status')->default('open')->change();
            $table->dropUnique(['uuid']);
            $table->dropColumn(['uuid', 'court_id']);
        });
    }
};
