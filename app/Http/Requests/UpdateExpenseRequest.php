<?php

namespace App\Http\Requests;

use App\Enums\ExpensePaymentMethod;
use App\Enums\ExpenseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy checked in Livewire component
    }

    public function rules(): array
    {
        return [
            'title'             => ['required', 'string', 'max:255'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'amount'            => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'currency'          => ['nullable', 'string', 'max:10'],
            'expense_date'      => ['required', 'date', 'before_or_equal:today'],
            'category_id'       => ['nullable', 'integer', 'exists:expense_categories,id'],
            'payment_method'    => ['nullable', Rule::in(ExpensePaymentMethod::values())],
            'vendor_name'       => ['nullable', 'string', 'max:255'],
            'status'            => ['required', Rule::in(ExpenseStatus::values())],
            'is_tax_deductible' => ['boolean'],
            'receipt'           => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:5120'],
            'metadata'          => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min'                   => __('expenses.validation.amount_min'),
            'expense_date.before_or_equal' => __('expenses.validation.date_future'),
            'receipt.max'                  => __('expenses.validation.receipt_size'),
            'receipt.mimes'                => __('expenses.validation.receipt_type'),
        ];
    }
}
