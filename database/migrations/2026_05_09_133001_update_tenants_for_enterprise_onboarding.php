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
            $table->string('status')->default('onboarding')->change();
            $table->uuid('onboarding_uuid')->nullable()->unique()->after('status');
            $table->integer('onboarding_duration')->nullable()->after('onboarding_completed_at');
            $table->timestamp('abandoned_at')->nullable()->after('onboarding_duration');
            $table->string('completed_from_locale')->nullable()->after('abandoned_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'onboarding_uuid',
                'onboarding_duration',
                'abandoned_at',
                'completed_from_locale',
            ]);
        });
    }
};
