<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Task;
use App\Models\LegalCase;

class AiInsightsWidget extends Component
{
    public function render()
    {
        $tenantId = auth()->user()->tenant_id;
        
        // Mocking AI Insights: Tasks that AI extracted with urgent deadlines (due next 3 days)
        // Or unassigned tasks
        $urgentDeadlinesCount = Task::where('tenant_id', $tenantId)
            ->where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->where('due_date', '<=', now()->addDays(3))
            ->count();
            
        $inactiveFilesCount = LegalCase::where('tenant_id', $tenantId)
            ->where('status', 'open')
            ->whereDoesntHave('activities', function($q) {
                $q->where('created_at', '>=', now()->subDays(30));
            })
            ->count();

        return view('livewire.dashboard.ai-insights-widget', [
            'urgentDeadlinesCount' => $urgentDeadlinesCount,
            'inactiveFilesCount' => $inactiveFilesCount,
        ]);
    }
}
