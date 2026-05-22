<?php

namespace App\Http\Requests;

use App\Enums\HearingType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHearingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Handled by Policy
    }

    public function rules(): array
    {
        return [
            'case_id'           => ['required', 'exists:cases,id'],
            'title'             => ['required', 'string', 'max:255'],
            'hearing_type'      => ['required', Rule::in(HearingType::values())],
            'hearing_date'      => ['required', 'date', 'after:now'],
            'court_id'          => ['nullable', 'exists:courts,id'],
            'courtroom'         => ['nullable', 'string', 'max:100'],
            'judge_name'        => ['nullable', 'string', 'max:255'],
            'clerk_name'        => ['nullable', 'string', 'max:255'],
            'assigned_to'       => ['nullable', 'exists:users,id'],
            'procedural_notes'  => ['nullable', 'string', 'max:2000'],
        ];
    }
}
