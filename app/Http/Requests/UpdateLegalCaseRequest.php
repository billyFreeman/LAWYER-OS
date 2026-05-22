<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLegalCaseRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'status' => [
                'sometimes',
                Rule::in(['open', 'pending', 'closed']),
            ],

            'client_id' => [
                'sometimes',
                'integer',
                Rule::exists('clients', 'id')->where(function ($query) {
                    return $query->where('tenant_id', auth()->user()->tenant_id);
                }),
            ],

            'started_at' => ['nullable', 'date'],
            'closed_at' => ['nullable', 'date', 'after_or_equal:started_at'],
        ];
    }
}