<?php

namespace App\Livewire\Cases;

use App\Enums\HearingOutcomeType;
use App\Enums\HearingStatus;
use App\Enums\HearingType;
use App\Models\Hearing;
use App\Models\LegalCase;
use App\Services\Hearings\HearingService;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class HearingForm extends ModalComponent
{
    public $caseId;
    public $hearingId;
    public $hearing;

    // Form fields
    public $hearing_type;
    public $hearing_date;
    public $courtroom;
    public $judge_name;
    public $clerk_name;
    public $procedural_notes;
    
    // Status & Outcome
    public $status;
    public $outcome_type;
    public $result;
    public $judgment_summary;
    public $postponement_reason;
    public $next_hearing_date;

    public function mount($caseId, $hearingId = null)
    {
        $this->caseId = $caseId;
        $this->hearingId = $hearingId;

        if ($this->hearingId) {
            $this->hearing = Hearing::findOrFail($this->hearingId);
            $this->hearing_type = $this->hearing->hearing_type->value;
            $this->hearing_date = $this->hearing->hearing_date->format('Y-m-d\TH:i');
            $this->courtroom = $this->hearing->courtroom;
            $this->judge_name = $this->hearing->judge_name;
            $this->clerk_name = $this->hearing->clerk_name;
            $this->procedural_notes = $this->hearing->procedural_notes;
            $this->status = $this->hearing->status->value;
            $this->outcome_type = $this->hearing->outcome_type?->value;
            $this->result = $this->hearing->result;
            $this->judgment_summary = $this->hearing->judgment_summary;
            $this->postponement_reason = $this->hearing->postponement_reason;
            $this->next_hearing_date = $this->hearing->next_hearing_date?->format('Y-m-d\TH:i');
        } else {
            $this->hearing_type = HearingType::FirstSession->value;
            $this->hearing_date = now()->addDays(7)->format('Y-m-d\T09:00');
            $this->status = HearingStatus::Scheduled->value;
        }
    }

    public function save(HearingService $service)
    {
        $this->validate([
            'hearing_type' => 'required|string',
            'hearing_date' => 'required',
            'status'       => 'required|string',
        ]);

        $case = LegalCase::findOrFail($this->caseId);
        $data = [
            'tenant_id'         => $case->tenant_id,
            'case_id'           => $this->caseId,
            'hearing_type'      => $this->hearing_type,
            'hearing_date'      => $this->hearing_date,
            'courtroom'         => $this->courtroom,
            'judge_name'        => $this->judge_name,
            'clerk_name'        => $this->clerk_name,
            'procedural_notes'  => $this->procedural_notes,
            'created_by'        => auth()->id(),
            'status'            => $this->status,
            'outcome_type'      => $this->outcome_type,
            'result'            => $this->result,
            'judgment_summary'  => $this->judgment_summary,
            'postponement_reason' => $this->postponement_reason,
            'next_hearing_date' => $this->next_hearing_date,
        ];

        if ($this->hearingId) {
            $hearing = Hearing::findOrFail($this->hearingId);
            
            if ($this->status !== $hearing->status->value) {
                if ($this->status === HearingStatus::Postponed->value) {
                    $service->postpone($hearing, $this->next_hearing_date, $this->postponement_reason);
                } elseif ($this->status === HearingStatus::Completed->value) {
                    $service->markAsCompleted($hearing, $data);
                } elseif ($this->status === HearingStatus::Canceled->value) {
                    $service->cancel($hearing, $this->postponement_reason);
                } else {
                    $service->update($hearing, $data);
                }
            } else {
                $service->update($hearing, $data);
            }
        } else {
            $service->create($data);
        }

        $this->dispatch('hearingSaved');
        $this->closeModal();
        
        session()->flash('success', 'Hearing procedural state updated.');
    }

    public function render()
    {
        return view('livewire.cases.hearing-form', [
            'types' => HearingType::cases(),
            'statuses' => HearingStatus::cases(),
            'outcomes' => HearingOutcomeType::cases(),
        ]);
    }
}
