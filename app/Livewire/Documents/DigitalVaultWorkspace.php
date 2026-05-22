<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use App\Models\Document;
use App\Models\Client;
use App\Models\LegalCase;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class DigitalVaultWorkspace extends Component
{
    use WithPagination;

    public string $search = '';
    public string $aiStatus = '';
    public string $clientId = '';
    public string $caseId = '';
    public string $selectedCategory = '';
    public bool $isStarred = false;
    public bool $isConfidential = false;

    public ?int $selectedDocumentId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'aiStatus' => ['except' => ''],
        'clientId' => ['except' => ''],
        'caseId' => ['except' => ''],
    ];

    #[On('filtersUpdated')]
    public function updateFilters(array $filters): void
    {
        $this->search = $filters['search'] ?? '';
        $this->aiStatus = $filters['aiStatus'] ?? '';
        $this->clientId = $filters['clientId'] ?? '';
        $this->caseId = $filters['caseId'] ?? '';
        $this->selectedCategory = $filters['category'] ?? '';
        $this->isStarred = (bool)($filters['isStarred'] ?? false);
        $this->isConfidential = (bool)($filters['isConfidential'] ?? false);
        
        $this->resetPage();
    }

    #[On('documentUpdated')]
    public function handleDocumentUpdated(): void
    {
        // Simply refreshes the view and data listing
    }

    public function selectDocument(int $id): void
    {
        $this->selectedDocumentId = $id;
        $this->dispatch('documentSelected', id: $id);
    }

    public function toggleStar(int $id): void
    {
        $tenantId = auth()->user()->tenant_id;
        $document = Document::where('tenant_id', $tenantId)->find($id);
        
        if ($document) {
            $document->update(['is_starred' => !$document->is_starred]);
            // If the starred document is the currently open one, reload it
            if ($this->selectedDocumentId === $id) {
                $this->dispatch('documentSelected', id: $id);
            }
        }
    }

    public function toggleConfidential(int $id): void
    {
        $tenantId = auth()->user()->tenant_id;
        $document = Document::where('tenant_id', $tenantId)->find($id);

        if ($document) {
            $document->update(['is_confidential' => !$document->is_confidential]);
            // If the confidential document is the currently open one, reload it
            if ($this->selectedDocumentId === $id) {
                $this->dispatch('documentSelected', id: $id);
            }
        }
    }

    public function deleteDocument(int $id): void
    {
        $tenantId = auth()->user()->tenant_id;
        $document = Document::where('tenant_id', $tenantId)->find($id);

        if ($document) {
            $document->delete();
            if ($this->selectedDocumentId === $id) {
                $this->selectedDocumentId = null;
                $this->dispatch('documentSelected', id: 0);
            }
            session()->flash('success', __('تم حذف المستند بنجاح.'));
        }
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;

        // Base query with strict tenant isolation
        $query = Document::query()->where('tenant_id', $tenantId);

        // Apply filters
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('original_name', 'like', '%' . $this->search . '%')
                  ->orWhere('ai_summary', 'like', '%' . $this->search . '%')
                  ->orWhere('generation_metadata->ocr_text', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->aiStatus) {
            $query->where('ai_processing_status', $this->aiStatus);
        }

        if ($this->clientId) {
            $query->whereHas('case', function ($q) {
                $q->where('client_id', $this->clientId);
            });
        }

        if ($this->caseId) {
            $query->where('case_id', $this->caseId);
        }

        if ($this->isStarred) {
            $query->where('is_starred', true);
        }

        if ($this->isConfidential) {
            $query->where('is_confidential', true);
        }

        if ($this->selectedCategory) {
            $query->where(function ($q) {
                if ($this->selectedCategory === 'حكم') {
                    $q->where('name', 'like', '%حكم%')
                      ->orWhere('original_name', 'like', '%حكم%')
                      ->orWhere('tags', 'like', '%حكم%')
                      ->orWhere('tags', 'like', '%judgment%');
                } else {
                    $q->where('name', 'like', '%' . $this->selectedCategory . '%')
                      ->orWhere('original_name', 'like', '%' . $this->selectedCategory . '%')
                      ->orWhere('tags', 'like', '%' . $this->selectedCategory . '%');
                }
            });
        }

        $documents = $query->latest()->paginate(10);

        // Calculate workspace stats
        $totalDocsCount = Document::where('tenant_id', $tenantId)->count();
        $totalBytesUsed = Document::where('tenant_id', $tenantId)->sum('size');
        
        // Conversions
        $storageUsedFormatted = number_format($totalBytesUsed / (1024 * 1024), 2) . ' MB';
        $storageLimitBytes = 5 * 1024 * 1024 * 1024; // 5 GB limit
        $storagePercentage = min(100, round(($totalBytesUsed / $storageLimitBytes) * 100, 1));

        $processingCount = Document::where('tenant_id', $tenantId)
            ->whereIn('ai_processing_status', ['pending', 'queued', 'processing'])
            ->count();

        $starredCount = Document::where('tenant_id', $tenantId)->where('is_starred', true)->count();

        return view('livewire.documents.digital-vault-workspace', [
            'documents' => $documents,
            'totalDocsCount' => $totalDocsCount,
            'storageUsedFormatted' => $storageUsedFormatted,
            'storagePercentage' => $storagePercentage,
            'processingCount' => $processingCount,
            'starredCount' => $starredCount,
        ])->layout('layouts.app');
    }
}
