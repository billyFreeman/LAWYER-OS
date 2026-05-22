<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AIGeneration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AIAnalyticsController extends Controller
{
    public function index()
    {
        // Global Stats
        $totalGenerations = AIGeneration::withoutGlobalScopes()->count();
        $totalTokens = AIGeneration::withoutGlobalScopes()->sum('tokens_used');
        $failedJobs = AIGeneration::withoutGlobalScopes()->where('status', 'failed')->count();

        // AI Usage per Tenant
        $usagePerTenant = AIGeneration::withoutGlobalScopes()
            ->select('tenant_id', DB::raw('count(*) as generations_count'), DB::raw('sum(tokens_used) as total_tokens'))
            ->groupBy('tenant_id')
            ->with('tenant:id,name,domain')
            ->orderByDesc('total_tokens')
            ->get();

        // Feature Breakdown
        $featureUsage = AIGeneration::withoutGlobalScopes()
            ->select('feature_type', DB::raw('count(*) as count'), DB::raw('sum(tokens_used) as tokens'))
            ->groupBy('feature_type')
            ->get();

        return view('ai-analytics.index', compact(
            'totalGenerations',
            'totalTokens',
            'failedJobs',
            'usagePerTenant',
            'featureUsage'
        ));
    }
}
