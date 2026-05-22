<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HearingResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'uuid'              => $this->uuid,
            'title'             => $this->title,
            'type'              => $this->hearing_type->value,
            'type_label'        => $this->hearing_type->label(),
            'type_badge'        => $this->hearing_type->badgeClass(),
            'status'            => $this->status->value,
            'status_label'      => $this->status->label(),
            'status_badge'      => $this->status->badgeClass(),
            'hearing_date'      => $this->hearing_date->toISOString(),
            'court_name'        => $this->court ? $this->court->name : 'N/A',
            'courtroom'         => $this->courtroom,
            'judge_name'        => $this->judge_name,
            'clerk_name'        => $this->clerk_name,
            'assigned_lawyer'   => $this->assignedLawyer ? $this->assignedLawyer->name : 'Unassigned',
            'case_title'        => $this->legalCase->title,
            'outcome'           => $this->result,
            'judgment_summary'  => $this->judgment_summary,
            'procedural_notes'  => $this->procedural_notes,
        ];
    }
}
