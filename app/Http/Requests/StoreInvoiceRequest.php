<?php

namespace App\Http\Requests;

use App\Enums\InvoiceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy checked in controller
    }

    public function rules(): array
    {
        return [
            'client_id'  => ['required', 'integer', 'exists:clients,id'],
            'case_id'    => ['nullable', 'integer', 'exists:cases,id'],
            'issue_date' => ['required', 'date'],
            'due_date'   => ['required', 'date', 'after_or_equal:issue_date'],
            'notes'      => ['nullable', 'string', 'max:2000'],

            // Line items — at least one required
            'items'                  => ['required', 'array', 'min:1'],
            'items.*.description'    => ['required', 'string', 'max:500'],
            'items.*.quantity'       => ['required', 'integer', 'min:1'],
            'items.*.unit_price'     => ['required', 'numeric', 'min:0'],
        ];
    }
}
