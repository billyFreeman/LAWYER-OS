<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy checked in controller
    }

    public function rules(): array
    {
        return [
            'client_id'  => ['sometimes', 'integer', 'exists:clients,id'],
            'case_id'    => ['nullable', 'integer', 'exists:cases,id'],
            'issue_date' => ['sometimes', 'date'],
            'due_date'   => ['sometimes', 'date', 'after_or_equal:issue_date'],
            'notes'      => ['nullable', 'string', 'max:2000'],

            // Items are optional on update — if provided, they fully replace existing items
            'items'                  => ['sometimes', 'array', 'min:1'],
            'items.*.description'    => ['required_with:items', 'string', 'max:500'],
            'items.*.quantity'       => ['required_with:items', 'integer', 'min:1'],
            'items.*.unit_price'     => ['required_with:items', 'numeric', 'min:0'],
        ];
    }
}
