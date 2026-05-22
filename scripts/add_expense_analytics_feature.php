<?php

use App\Models\Plan;

$plans = Plan::whereIn('slug', ['professional', 'enterprise'])->get();

if ($plans->isEmpty()) {
    echo "No professional/enterprise plans found — skipping.\n";
    return;
}

foreach ($plans as $plan) {
    $features = $plan->features ?? [];
    if (!in_array('expense_analytics', $features)) {
        $features[] = 'expense_analytics';
        $plan->update(['features' => $features]);
        echo "✅ Added expense_analytics to plan: {$plan->slug}\n";
    } else {
        echo "ℹ️  Already set on plan: {$plan->slug}\n";
    }
}
