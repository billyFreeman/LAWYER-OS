<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize()
    {
        return true; // handled by policy
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high']),
            ],
            
            'status' => [
                'required',
                Rule::in(['pending', 'in_progress', 'completed', 'overdue']),
            ],
            
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
            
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
