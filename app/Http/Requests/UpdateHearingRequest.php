<?php

namespace App\Http\Requests;

use App\Enums\HearingType;
use App\Enums\HearingStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHearingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'             => ['sometimes', 'required', 'string', 'max:255'],
            'hearing_type'      => ['sometimes', 'required', Rule::in(HearingType::values())],
            'hearing_date'      => ['sometimes', 'required', 'date'],
            'status'            => ['sometimes', 'required', Rule::in(HearingStatus::values())],
            'court_id'          => ['nullable', 'exists:courts,id'],
            'courtroom'         => ['nullable', 'string', 'max:100'],
            'judge_name'        => ['nullable', 'string', 'max:255'],
            'clerk_name'        => ['nullable', 'string', 'max:255'],
            'assigned_to'       => ['nullable', 'exists:users,id'],
            'procedural_notes'  => ['nullable', 'string', 'max:2000'],
            'result'            => ['nullable', 'string', 'max:2000'],
            'judgment_summary'  => ['nullable', 'string'],
        ];
    }
}
