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
        $plans = \App\Models\Plan::whereIn('slug', ['professional', 'enterprise'])->get();
        foreach ($plans as $plan) {
            $features = $plan->features ?? [];
            if (!in_array('expense_analytics', $features)) {
                $features[] = 'expense_analytics';
                $plan->features = $features;
                $plan->save();
            }
        }
        \Illuminate\Support\Facades\Cache::forget('billing.public_plans');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $plans = \App\Models\Plan::whereIn('slug', ['professional', 'enterprise'])->get();
        foreach ($plans as $plan) {
            $features = $plan->features ?? [];
            if (($key = array_search('expense_analytics', $features)) !== false) {
                unset($features[$key]);
                // Re-index array to prevent JSON object conversion in some DBs
                $plan->features = array_values($features);
                $plan->save();
            }
        }
        \Illuminate\Support\Facades\Cache::forget('billing.public_plans');
    }
};
