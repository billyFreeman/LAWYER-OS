<?php

namespace App\Livewire\Cases;

use App\Models\LegalCase;
use App\Models\Hearing;
use Livewire\Component;
use Livewire\WithPagination;

class HearingsIndex extends Component
{
    use WithPagination;

    public $caseId;
    
    protected $listeners = ['hearingSaved' => '$refresh'];

    public function mount($caseId)
    {
        $this->caseId = $caseId;
    }

    public function render()
    {
        $case = LegalCase::with(['hearings' => function($q) {
            $q->orderBy('hearing_date', 'asc');
        }])->findOrFail($this->caseId);

        $hearings = Hearing::where('case_id', $this->caseId)
            ->orderBy('hearing_date', 'desc')
            ->paginate(10);

        return view('livewire.cases.hearings-index', [
            'case' => $case,
            'hearings' => $hearings,
            'nextHearing' => $case->nextHearing(),
            'metrics' => [
                'total' => $case->hearings()->count(),
                'completed' => $case->hearings()->where('status', \App\Enums\HearingStatus::Completed)->count(),
                'postponed' => $case->hearings()->where('status', \App\Enums\HearingStatus::Postponed)->count(),
            ]
        ]);
    }
}
