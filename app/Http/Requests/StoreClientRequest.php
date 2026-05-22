<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('clients')->where(function ($query) {
                    return $query->where('tenant_id', tenant());
                }),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'type' => ['required', 'string', Rule::in(\App\Enums\ClientType::values())],
            'cin' => [
                'nullable', 
                'string', 
                'max:50',
                Rule::unique('clients')->where(function ($query) {
                    return $query->where('tenant_id', tenant());
                }),
            ],
            'rc' => [
                'nullable', 
                'string', 
                'max:100',
                Rule::unique('clients')->where(function ($query) {
                    return $query->where('tenant_id', tenant());
                }),
            ],
            'patent' => ['nullable', 'string', 'max:100'],
            'cnss_number' => ['nullable', 'string', 'max:100'],
        ];
    }
}
