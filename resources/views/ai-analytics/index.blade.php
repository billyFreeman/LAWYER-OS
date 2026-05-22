@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-8 max-w-7xl mx-auto w-full">
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="font-h1 text-primary mb-2">AI Cost Analytics</h1>
            <p class="text-slate-500 font-body-sm">Global overview of AI token usage, generation jobs, and tenant consumption.</p>
        </div>
    </div>

    <!-- Top KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600">
                    <span class="material-symbols-outlined">auto_awesome</span>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Generations</div>
                    <div class="text-2xl font-bold text-slate-800">{{ number_format($totalGenerations) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-amber-600">
                    <span class="material-symbols-outlined">generating_tokens</span>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Tokens Used</div>
                    <div class="text-2xl font-bold text-slate-800">{{ number_format($totalTokens) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-red-50 rounded-lg flex items-center justify-center text-red-600">
                    <span class="material-symbols-outlined">error</span>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-500">Failed Jobs</div>
                    <div class="text-2xl font-bold text-slate-800">{{ number_format($failedJobs) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- AI Usage per Tenant Table -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200 bg-slate-50">
                <h3 class="font-h3 text-primary flex items-center gap-2">
                    <span class="material-symbols-outlined">business</span>
                    AI Usage per Tenant
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-white">
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Tenant</th>
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Generations</th>
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Tokens Used</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($usagePerTenant as $usage)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-slate-800">{{ $usage->tenant->name ?? 'Unknown' }}</div>
                                    <div class="text-xs text-slate-500">{{ $usage->tenant->domain ?? 'N/A' }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ number_format($usage->generations_count) }} jobs
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right font-mono font-medium text-slate-700">
                                    {{ number_format($usage->total_tokens) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 px-6 text-center text-slate-500">
                                    No AI usage data recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Feature Breakdown -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200 bg-slate-50">
                <h3 class="font-h3 text-primary flex items-center gap-2">
                    <span class="material-symbols-outlined">donut_large</span>
                    Feature Breakdown
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    @forelse($featureUsage as $feature)
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-semibold text-slate-700 capitalize">{{ str_replace('_', ' ', $feature->feature_type) }}</span>
                                <span class="text-sm font-medium text-slate-500">{{ number_format($feature->tokens) }} tokens</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                @php
                                    $percentage = $totalTokens > 0 ? ($feature->tokens / $totalTokens) * 100 : 0;
                                @endphp
                                <div class="bg-primary h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                            <div class="mt-1 text-xs text-slate-400 text-right">{{ number_format($feature->count) }} requests</div>
                        </div>
                    @empty
                        <div class="text-center text-slate-500 py-4">No data available</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
