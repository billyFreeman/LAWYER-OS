<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Document;

class AiMonitorWidget extends Component
{
    public function render()
    {
        $tenantId = auth()->user()->tenant_id;
        
        $processingCount = Document::where('tenant_id', $tenantId)
            ->whereIn('ai_processing_status', ['pending', 'queued', 'processing'])
            ->count();
            
        $failedCount = Document::where('tenant_id', $tenantId)
            ->where('ai_processing_status', 'failed')
            ->count();
            
        $reviewCount = Document::where('tenant_id', $tenantId)
            ->where('ai_processing_status', 'requires_review')
            ->count();

        return view('livewire.dashboard.ai-monitor-widget', [
            'processingCount' => $processingCount,
            'failedCount'     => $failedCount,
            'reviewCount'     => $reviewCount,
        ]);
    }
}
