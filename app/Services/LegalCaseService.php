<?php

namespace App\Services;

use App\Models\LegalCase;
use App\Repositories\LegalCaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class LegalCaseService extends BaseService
{
    protected LegalCaseRepository $repository;

    public function __construct(LegalCaseRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * List cases with optional search, filters, and pagination.
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->searchWithFilters($filters);
    }

    /**
     * Create a new case with all related engine entities (parties, claims, fields).
     * Wrapped in a transaction for atomicity.
     */
    public function createCaseWithEngine(array $data): LegalCase
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($data) {
            $tenantId = tenant();

            // 1. Create the main case
            $caseData = $data['case'];
            $caseData['tenant_id'] = $tenantId;
            
            if (isset($caseData['status']) && $caseData['status'] === 'closed') {
                $caseData['closed_at'] ??= now();
            }

            $case = $this->repository->create($caseData);

            // 2. Create Procedural Parties
            if (!empty($data['parties'])) {
                foreach ($data['parties'] as $party) {
                    // Ensure tenant_id is inherited from the case
                    $party['tenant_id'] = $case->tenant_id;
                    $case->parties()->create($party);
                }
            }

            // 3. Create Legal Claims
            if (!empty($data['claims'])) {
                foreach ($data['claims'] as $index => $claim) {
                    $claim['ordering'] = $index;
                    $claim['tenant_id'] = $case->tenant_id;
                    $case->claims()->create($claim);
                }
            }

            // 4. Create Legal Metadata (Case Fields)
            if (!empty($data['fields'])) {
                foreach ($data['fields'] as $key => $field) {
                    $case->fields()->create([
                        'tenant_id' => $case->tenant_id,
                        'key' => $key,
                        'type' => $field['type'] ?? 'text',
                        'value' => $field['value'],
                        'metadata' => $field['metadata'] ?? null
                    ]);
                }
            }

            return $case->fresh(['client', 'court', 'parties', 'claims', 'fields']);
        });
    }

    /**
     * Update an existing case with its related engine entities.
     */
    public function updateCaseWithEngine(LegalCase $case, array $data): LegalCase
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($case, $data) {
            $tenantId = tenant();

            // 1. Update the main case
            $caseData = $data['case'];
            
            if (isset($caseData['status']) && $caseData['status'] === 'closed' && $case->status !== 'closed') {
                $caseData['closed_at'] ??= now();
            } elseif (isset($caseData['status']) && $caseData['status'] !== 'closed' && $case->status === 'closed') {
                $caseData['closed_at'] = null;
            }

            $case->update($caseData);

            // 2. Sync Procedural Parties (Simple approach: delete and recreate)
            $case->parties()->delete();
            if (!empty($data['parties'])) {
                foreach ($data['parties'] as $party) {
                    // Remove internal fields that might have come from array mapping
                    unset($party['id'], $party['uuid'], $party['case_id'], $party['created_at'], $party['updated_at'], $party['deleted_at']);
                    
                    // Ensure tenant_id is inherited from the case
                    $party['tenant_id'] = $case->tenant_id;
                    $case->parties()->create($party);
                }
            }

            // 3. Sync Legal Claims
            $case->claims()->delete();
            if (!empty($data['claims'])) {
                foreach ($data['claims'] as $index => $claim) {
                    unset($claim['id'], $claim['uuid'], $claim['case_id'], $claim['created_at'], $claim['updated_at']);
                    $claim['ordering'] = $index;
                    $claim['tenant_id'] = $case->tenant_id;
                    $case->claims()->create($claim);
                }
            }

            // 4. Sync Legal Metadata (Case Fields)
            if (!empty($data['fields'])) {
                foreach ($data['fields'] as $key => $field) {
                    $case->fields()->updateOrCreate(
                        ['key' => $key],
                        [
                            'tenant_id' => $case->tenant_id,
                            'type' => $field['type'] ?? 'text',
                            'value' => $field['value'],
                            'metadata' => $field['metadata'] ?? null
                        ]
                    );
                }
            }

            return $case->fresh(['client', 'court', 'parties', 'claims', 'fields']);
        });
    }

    /**
     * Create a new case (simple).
     * Auto-assigns tenant_id from the container.
     */
    public function create(array $data): LegalCase
    {
        $data['tenant_id'] = tenant();

        if (isset($data['status']) && $data['status'] === 'closed') {
            $data['closed_at'] ??= now()->toDateTimeString();
        }

        return $this->repository->create($data);
    }

    /**
     * Update an existing case.
     * Handles status changes and ensures historical timestamps are preserved or cleared.
     */
    public function update(LegalCase $case, array $data): LegalCase
    {
        $oldStatus = $case->status;
        $newStatus = $data['status'] ?? null;

        if ($newStatus === 'closed' && $oldStatus !== 'closed') {
            $data['closed_at'] ??= now();
        } elseif ($newStatus && $newStatus !== 'closed' && $oldStatus === 'closed') {
            $data['closed_at'] = null;
        }

        $this->repository->update($case, $data);

        return $case->fresh(['client', 'court', 'parties']);
    }

    /**
     * Soft-delete a case.
     */
    public function delete(LegalCase $case): bool
    {
        return $this->repository->delete($case);
    }
}
