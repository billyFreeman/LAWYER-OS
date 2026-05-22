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
        Schema::table('users', function (Blueprint $table) {
            $table->string('bar_number')->nullable()->after('is_firm_owner');
            $table->string('professional_phone')->nullable()->after('bar_number');
            $table->json('specialties')->nullable()->after('professional_phone');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('legal_name')->nullable()->after('name');
            $table->string('email')->nullable()->after('legal_name');
            $table->string('phone')->nullable()->after('email');
            $table->string('expected_team_size')->nullable()->after('phone');
            $table->integer('lawyers_count')->nullable()->after('expected_team_size');
            $table->json('practice_areas')->nullable()->after('lawyers_count');
            $table->string('preferred_language')->default('en')->after('practice_areas');
            $table->string('logo_path')->nullable()->after('preferred_language');
            $table->string('stamp_path')->nullable()->after('logo_path');
            $table->string('signature_path')->nullable()->after('stamp_path');
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->after('signature_path');
            $table->boolean('is_onboarding_completed')->default(false)->after('owner_user_id');
            $table->integer('onboarding_step')->nullable()->after('is_onboarding_completed');
            $table->timestamp('onboarding_started_at')->nullable()->after('onboarding_step');
            $table->timestamp('onboarding_completed_at')->nullable()->after('onboarding_started_at');
            $table->string('subscription_status')->default('trial')->after('onboarding_completed_at');
            $table->string('plan_id')->nullable()->after('subscription_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bar_number', 'professional_phone', 'specialties']);
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropForeign(['owner_user_id']);
            $table->dropColumn([
                'legal_name', 'email', 'phone', 'expected_team_size', 'lawyers_count',
                'practice_areas', 'preferred_language', 'logo_path', 'stamp_path',
                'signature_path', 'owner_user_id', 'is_onboarding_completed',
                'onboarding_step', 'onboarding_started_at', 'onboarding_completed_at',
                'subscription_status', 'plan_id'
            ]);
        });
    }
};
