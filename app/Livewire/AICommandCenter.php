<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\AIDecisionAudit;
use Livewire\Component;
use Livewire\WithPagination;

class AICommandCenter extends Component
{
    use WithPagination;

    public string $currentTab = 'queue'; // queue, suggestions, failed, timeline, metrics

    public function setTab(string $tab): void
    {
        $this->currentTab = $tab;
        $this->resetPage();
    }

    /**
     * Quick Action: Retry Failed Jobs
     */
    public function retryAllFailed(): void
    {
        $tenantId = auth()->user()->tenant_id;
        $failedDocs = Document::where('tenant_id', $tenantId)
            ->where('ai_processing_status', 'failed')
            ->get();

        foreach ($failedDocs as $doc) {
            \App\Jobs\AI\RetryDocumentAIProcessingJob::dispatch($doc->id, $tenantId, auth()->id());
        }

        session()->flash('success', 'تم إعادة إرسال جميع المهام الفاشلة للمعالجة.');
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;

        $queue = null;
        $suggestions = null;
        $failed = null;
        $timeline = null;
        $metrics = [];

        if ($this->currentTab === 'queue') {
            $queue = Document::where('tenant_id', $tenantId)
                ->whereIn('ai_processing_status', ['pending', 'queued', 'processing'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } elseif ($this->currentTab === 'suggestions') {
            $suggestions = Document::where('tenant_id', $tenantId)
                ->where('ai_processing_status', 'requires_review')
                ->orderBy('ai_processed_at', 'desc')
                ->paginate(15);
        } elseif ($this->currentTab === 'failed') {
            $failed = Document::where('tenant_id', $tenantId)
                ->where('ai_processing_status', 'failed')
                ->orderBy('ai_failed_at', 'desc')
                ->paginate(15);
        } elseif ($this->currentTab === 'timeline') {
            $timeline = AIDecisionAudit::where('tenant_id', $tenantId)
                ->with(['document', 'user'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } elseif ($this->currentTab === 'metrics') {
            // Mocking cost metrics for MVP
            $totalProcessed = Document::where('tenant_id', $tenantId)
                ->whereNotNull('ai_processed_at')
                ->count();
                
            $metrics = [
                'total_documents' => $totalProcessed,
                'total_cost_usd' => number_format($totalProcessed * 0.015, 2), // $0.015 per doc approx
                'avg_confidence' => Document::where('tenant_id', $tenantId)
                                     ->whereNotNull('ai_confidence_score')
                                     ->avg('ai_confidence_score') ?? 0,
                'failed_rate' => $totalProcessed > 0 ? (Document::where('tenant_id', $tenantId)->where('ai_processing_status', 'failed')->count() / $totalProcessed) * 100 : 0
            ];
        }

        return view('livewire.ai-command-center', [
            'queue'       => $queue,
            'suggestions' => $suggestions,
            'failed'      => $failed,
            'timeline'    => $timeline,
            'metrics'     => $metrics,
        ])->layout('layouts.app');
    }
}
