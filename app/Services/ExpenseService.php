<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Repositories\ExpenseRepository;
use App\Services\Upload\UploadService;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExpenseService extends BaseService
{
    protected UploadService $uploadService;

    public function __construct(
        protected ExpenseRepository        $repository,
        protected ExpenseAnalyticsService  $analytics,
        UploadService $uploadService,
    ) {
        $this->uploadService = $uploadService;
    }

    // ─────────────────────────────────────────────
    // List
    // ─────────────────────────────────────────────

    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->filter($filters);
    }

    public function statusSummary(): array
    {
        return $this->repository->statusSummary();
    }

    // ─────────────────────────────────────────────
    // Categories
    // ─────────────────────────────────────────────

    /**
     * Returns system + tenant-specific categories ordered by system-first.
     */
    public function categories(int $tenantId): \Illuminate\Database\Eloquent\Collection
    {
        return ExpenseCategory::forTenant($tenantId)
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->get();
    }

    // ─────────────────────────────────────────────
    // Create
    // ─────────────────────────────────────────────

    public function create(array $data, ?UploadedFile $receipt = null): Expense
    {
        $expense = DB::transaction(function () use ($data, $receipt) {
            $data['tenant_id']  = tenant();
            $data['created_by'] = AuthFacade::id();

            if ($receipt) {
                $data['receipt_path'] = $this->uploadReceipt($receipt, (int) $data['tenant_id']);
            }

            return $this->repository->create($data);
        });

        // Bust analytics cache so the next dashboard load shows fresh data
        $this->analytics->clearCache((int) $expense->tenant_id);

        return $expense;
    }

    // ─────────────────────────────────────────────
    // Update
    // ─────────────────────────────────────────────

    public function update(Expense $expense, array $data, ?UploadedFile $receipt = null): Expense
    {
        $tenantId = (int) $expense->tenant_id;

        $updated = DB::transaction(function () use ($expense, $data, $receipt) {
            if ($receipt) {
                // Delete old receipt before uploading new one
                $this->deleteReceipt($expense);
                $data['receipt_path'] = $this->uploadReceipt($receipt, (int) $expense->tenant_id);
            }

            $this->repository->update($expense, $data);

            return $expense->fresh(['category', 'createdBy']);
        });

        $this->analytics->clearCache($tenantId);

        return $updated;
    }

    // ─────────────────────────────────────────────
    // Delete
    // ─────────────────────────────────────────────

    public function delete(Expense $expense): bool
    {
        $tenantId = (int) $expense->tenant_id;

        // Soft delete only — receipt retained for audit trail
        $result = $this->repository->delete($expense);

        $this->analytics->clearCache($tenantId);

        return $result;
    }

    // ─────────────────────────────────────────────
    // Receipt Management
    // ─────────────────────────────────────────────

    /**
     * Upload a receipt to the private disk under a tenant-scoped path.
     * Path: private/tenants/{tenant_id}/receipts/{uuid}.{ext}
     */
    public function uploadReceipt(UploadedFile $file, int $tenantId): string
    {
        return $this->uploadService->storeUploadedFile($file, 'private', $tenantId);
    }

    /**
     * Delete receipt file from private storage.
     */
    public function deleteReceipt(Expense $expense): void
    {
        if ($expense->hasReceipt()) {
            $deleted = $this->uploadService->delete($expense->receipt_path);
            if ($deleted) {
                $expense->update(['receipt_path' => null]);
            }
        }
    }

    /**
     * Generate a signed, temporary URL for secure receipt access.
     */
    public function receiptSignedUrl(Expense $expense): ?string
    {
        if (!$expense->hasReceipt()) {
            return null;
        }

        // Laravel local private disk does not support temporaryUrl() natively.
        // We use a signed route approach instead (production: swap to S3 temporaryUrl).
        return \Illuminate\Support\Facades\URL::signedRoute('expenses.receipt.download', [
            'locale'  => app()->getLocale() ?? 'en',
            'expense' => $expense->id,
        ]);
    }
}
