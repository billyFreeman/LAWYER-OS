<?php

namespace App\Repositories;

use App\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

class InvoiceRepository extends BaseRepository
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    /**
     * Paginated list with optional filters:
     *  - status       : draft|sent|paid|overdue|cancelled
     *  - client_id    : int
     *  - issue_from   : date string (Y-m-d)
     *  - issue_to     : date string (Y-m-d)
     *  - due_from     : date string (Y-m-d)
     *  - due_to       : date string (Y-m-d)
     */
    public function filter(array $filters = []): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with(['client', 'legalCase', 'items', 'payments'])
            ->when($filters['status'] ?? null, fn ($q, $status) =>
                $q->where('status', $status)
            )
            ->when($filters['client_id'] ?? null, fn ($q, $clientId) =>
                $q->where('client_id', $clientId)
            )
            ->when($filters['issue_from'] ?? null, fn ($q, $date) =>
                $q->whereDate('issue_date', '>=', $date)
            )
            ->when($filters['issue_to'] ?? null, fn ($q, $date) =>
                $q->whereDate('issue_date', '<=', $date)
            )
            ->when($filters['due_from'] ?? null, fn ($q, $date) =>
                $q->whereDate('due_date', '>=', $date)
            )
            ->when($filters['due_to'] ?? null, fn ($q, $date) =>
                $q->whereDate('due_date', '<=', $date)
            )
            ->latest()
            ->paginate();
    }

    /**
     * Create invoice + its line items inside a transaction.
     */
    public function createWithItems(array $data, array $items): Invoice
    {
        $invoice = $this->model->create($data);

        foreach ($items as $item) {
            $invoice->items()->create($item);
        }

        // Recalculate total from persisted items
        $invoice->recalculateTotal();

        return $invoice->load(['client', 'items']);
    }

    /**
     * Update invoice and sync its line items.
     */
    public function updateWithItems(Invoice $invoice, array $data, array $items): Invoice
    {
        $invoice->update($data);

        $existingIds = collect($items)->pluck('id')->filter();

        // Delete only items that were removed by the user
        $invoice->items()
            ->whereNotIn('id', $existingIds)
            ->delete();

        // Update existing items, create new ones
        foreach ($items as $itemData) {
            $invoice->items()->updateOrCreate(
                ['id' => $itemData['id'] ?? null],
                $itemData
            );
        }

        $invoice->recalculateTotal();

        return $invoice->load(['client', 'legalCase', 'items']);
    }
}
