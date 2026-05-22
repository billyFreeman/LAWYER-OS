<?php

namespace App\Http\Resources;

use App\Services\ExpenseService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var \App\Models\Expense $this */
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'amount'           => (float) $this->amount,
            'currency'         => $this->currency,
            'expense_date'     => $this->expense_date?->format('Y-m-d'),
            'payment_method'   => $this->payment_method?->value,
            'payment_method_label' => $this->payment_method?->label(),
            'vendor_name'      => $this->vendor_name,
            'status'           => $this->status?->value,
            'status_label'     => $this->status?->label(),
            'status_badge'     => $this->status?->badgeClass(),
            'is_tax_deductible'=> $this->is_tax_deductible,
            'has_receipt'      => $this->hasReceipt(),
            'receipt_url'      => $this->hasReceipt()
                ? app(ExpenseService::class)->receiptSignedUrl($this->resource)
                : null,
            'category'         => $this->whenLoaded('category', fn () => [
                'id'    => $this->category?->id,
                'name'  => $this->category?->name,
                'color' => $this->category?->color,
                'icon'  => $this->category?->icon,
            ]),
            'created_by'       => $this->whenLoaded('createdBy', fn () => [
                'id'   => $this->createdBy?->id,
                'name' => $this->createdBy?->name,
            ]),
            'created_at'       => $this->created_at?->toISOString(),
            'updated_at'       => $this->updated_at?->toISOString(),
        ];
    }
}
