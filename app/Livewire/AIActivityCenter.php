<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\AIDecisionAudit;
use Livewire\Component;
use Livewire\WithPagination;

class AIActivityCenter extends Component
{
    use WithPagination;

    public string $currentTab = 'queue'; // queue, audits, failed

    public function setTab(string $tab): void
    {
        $this->currentTab = $tab;
        $this->resetPage();
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;

        $queue = null;
        $audits = null;
        $failed = null;

        if ($this->currentTab === 'queue') {
            $queue = Document::where('tenant_id', $tenantId)
                ->whereIn('ai_processing_status', ['pending', 'queued', 'processing', 'requires_review'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } elseif ($this->currentTab === 'audits') {
            $audits = AIDecisionAudit::where('tenant_id', $tenantId)
                ->with(['document', 'user'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } elseif ($this->currentTab === 'failed') {
            $failed = Document::where('tenant_id', $tenantId)
                ->where('ai_processing_status', 'failed')
                ->orderBy('ai_failed_at', 'desc')
                ->paginate(10);
        }

        return view('livewire.ai-activity-center', [
            'queue'  => $queue,
            'audits' => $audits,
            'failed' => $failed,
        ]);
    }
}
