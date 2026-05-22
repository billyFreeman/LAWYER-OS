<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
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
            
            'priority' => [
                'sometimes',
                Rule::in(['low', 'medium', 'high']),
            ],
            
            'status' => [
                'sometimes',
                Rule::in(['pending', 'in_progress', 'completed', 'overdue']),
            ],
            
            'due_date' => ['nullable', 'date'],
            
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    return $query->where('tenant_id', auth()->user()->tenant_id);
                }),
            ],
            
            'case_id' => [
                'nullable',
                'integer',
                Rule::exists('cases', 'id')->where(function ($query) {
                    return $query->where('tenant_id', auth()->user()->tenant_id);
                }),
            ],
        ];
    }
}
