<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use App\Models\Client;
use App\Models\LegalCase;

class DocumentFilters extends Component
{
    public string $search = '';
    public string $aiStatus = '';
    public string $clientId = '';
    public string $caseId = '';
    public string $category = '';
    public bool $isStarred = false;
    public bool $isConfidential = false;

    public function updated(): void
    {
        $this->dispatch('filtersUpdated', [
            'search' => $this->search,
            'aiStatus' => $this->aiStatus,
            'clientId' => $this->clientId,
            'caseId' => $this->caseId,
            'category' => $this->category,
            'isStarred' => $this->isStarred,
            'isConfidential' => $this->isConfidential,
        ]);
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->aiStatus = '';
        $this->clientId = '';
        $this->caseId = '';
        $this->category = '';
        $this->isStarred = false;
        $this->isConfidential = false;
        $this->updated();
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;
        
        $clients = Client::where('tenant_id', $tenantId)->latest()->get();
        $cases = LegalCase::where('tenant_id', $tenantId)->latest()->get();

        return view('livewire.documents.document-filters', [
            'clients' => $clients,
            'cases' => $cases,
        ]);
    }
}
