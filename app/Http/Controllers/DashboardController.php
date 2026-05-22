<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\Task;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

        // 📊 KPIs - Efficiently count only
        $totalClientsCount = \App\Models\Client::count();
        
        $casesStats = LegalCase::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status = "open" THEN 1 ELSE 0 END) as open,
            SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END) as closed
        ')->first();

        $now = now()->toDateTimeString();
        $tasksStats = Task::selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status != 'completed' AND (due_date < '{$now}' OR status = 'overdue') THEN 1 ELSE 0 END) as overdue
        ")->first();

        // ⚖️ Latest Cases
        $latestCases = LegalCase::with('client')
            ->latest()
            ->limit(5)
            ->get();

        // 📅 Upcoming Tasks (Sorted by Urgency)
        $upcomingTasks = Task::with(['assignee', 'legalCase'])
            ->where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        // 📅 Recent Activity
        $recentActivities = Activity::with(['user', 'subject'])
            ->latest()
            ->limit(5)
            ->get();

        // ⚖️ Case Status Distribution (Calculate from real data)
        // For demo purposes, we will keep a slightly more dynamic logic or just calculate from DB
        $totalCases = $casesStats->total ?: 1;
        $caseStatusDistribution = [
            'open' => round(($casesStats->open / $totalCases) * 100),
            'closed' => round(($casesStats->closed / $totalCases) * 100),
            // We can add more specific types if the model has them, but using status for now
        ];

        return view('dashboard', compact(
            'totalClientsCount',
            'casesStats',
            'tasksStats',
            'latestCases',
            'upcomingTasks',
            'recentActivities',
            'caseStatusDistribution'
        ));
    }
}
