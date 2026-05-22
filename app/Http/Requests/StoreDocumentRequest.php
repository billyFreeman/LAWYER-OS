<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240', // 10MB limit
            
            'case_id' => [
                'required',
                Rule::exists('cases', 'id')->where(function ($query) {
                    if (auth()->user()->role === 'super_admin') {
                        return $query;
                    }
                    return $query->where('tenant_id', tenant());
                }),
            ],

            'template_id' => [
                'nullable',
                Rule::exists('document_templates', 'id')->where(function ($query) {
                    return $query->where('tenant_id', tenant());
                }),
            ],
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'case_id.exists' => 'The selected case is invalid or does not belong to your firm.',
            'file.mimes'      => 'Supported file types: PDF, DOC, DOCX, JPG, PNG.',
            'file.max'        => 'The file size must not exceed 10MB.',
        ];
    }
}
