<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLegalCaseRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $user = auth()->user();

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['open', 'pending', 'closed'])],
            
            // 🛡️ tenant_id required ONLY if super_admin
            'tenant_id' => [
                $user->role === 'super_admin' ? 'required' : 'nullable',
                'integer',
                'exists:tenants,id'
            ],

            'client_id' => [
                'required',
                'integer',
                Rule::exists('clients', 'id')->where(function ($query) use ($user) {
                    // For super_admin, we check against the provided tenant_id in the request
                    // For others, we check against their own tenant_id
                    $tenantId = $user->role === 'super_admin' 
                        ? $this->input('tenant_id') 
                        : $user->tenant_id;
                    
                    return $query->where('tenant_id', $tenantId);
                }),
            ],

            'started_at' => ['nullable', 'date'],
            'closed_at' => ['nullable', 'date', 'after_or_equal:started_at'],
        ];
    }
}