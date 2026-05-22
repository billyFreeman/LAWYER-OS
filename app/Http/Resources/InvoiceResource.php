<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'number'       => $this->number,
            'status'       => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
            'badge_class'  => $this->status->badgeClass(),

            'issue_date'   => $this->issue_date?->toDateString(),
            'due_date'     => $this->due_date?->toDateString(),
            'paid_at'      => $this->paid_at?->toDateTimeString(),

            'total_amount' => (float) $this->total_amount,
            'notes'        => $this->notes,

            // ── Eager-loaded relations ────────────────────
            'client' => $this->whenLoaded('client', fn () => [
                'id'    => $this->client->id,
                'name'  => $this->client->name,
                'email' => $this->client->email,
                'phone' => $this->client->phone,
            ]),

            'case' => $this->whenLoaded('legalCase', fn () => $this->legalCase ? [
                'id'    => $this->legalCase->id,
                'title' => $this->legalCase->title,
            ] : null),

            'items' => InvoiceItemResource::collection(
                $this->whenLoaded('items')
            ),

            'created_at'   => $this->created_at->toDateTimeString(),
            'updated_at'   => $this->updated_at->toDateTimeString(),
        ];
    }
}
