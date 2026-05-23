# Upload Boundaries

This document defines the allowed upload/write boundaries for the application and makes the stabilization baseline concrete for future contributors.

## Allowed Write Entrypoints

The only approved upload/write entrypoint for application storage is `App\Services\Upload\UploadService`.

Allowed `UploadService` methods:
- `storeUploadedFile(UploadedFile $file, string $category, int|string $tenantId)`
- `storeRaw(string $content, string $category, string $extension, int|string $tenantId)`
- `storeFromDisk(string $sourceDisk, string $sourcePath, string $category, int|string $tenantId, ?string $overrideFilename = null)`
- `storeFromLocalPath(string $absolutePath, string $category, int|string $tenantId, ?string $overrideFilename = null)`
- `delete(string $path)`
- `getLocalPathForProcessing(string $storagePath, string $category)`
- `getLocalPathForProcessingAny(string $path)`
- `getOnAny(string $path)`
- `mimeTypeOnAny(string $path)`

The storage resolver abstraction may be used for logical category-to-disk resolution, but any persistence operation must still route through `UploadService`.

## Forbidden Storage Patterns

Do not add or reuse the following patterns in application code:
- direct `Storage::disk(...)->put(...)` outside `UploadService`
- direct `Storage::disk(...)->putFile*` outside `UploadService`
- `storeAs()` or ad-hoc persistent file writes outside the central upload layer
- manual `storage_path('app/...')` writes for upload storage paths
- hardcoded tenant directories in storage paths
- public permanent URLs for sensitive tenant documents
- raw content persistence without `UploadService` validation and path normalization

## Tenant Path Contract

All upload destinations must preserve tenant isolation.

The tenant path contract is:

```text
tenants/{tenant_id}/{category}/{filename}
```

The tenant identifier must be derived from the current tenant context or from the owning resource, not from raw client input.

## Signed URL Rules

- Temporary access to uploaded tenant content must use signed URLs or controlled streaming endpoints.
- Permanent public URLs for sensitive tenant documents are prohibited.
- Signed URL generation and validation should be centralized, not duplicated across controllers.

## Lifecycle Flow

1. Upload request reaches a service/controller.
2. Upload data is validated and passed into `UploadService`.
3. `UploadService` performs security validation, tenant-aware path resolution, and the write.
4. The application records metadata and marks the document lifecycle state.
5. Downstream processing is dispatched through job queues.
6. Queue jobs use lifecycle marks such as `markProcessing()` and `markFailed()`.

## Queue Boundaries

- Jobs may use `UploadService` for local file preparation and read access.
- Jobs must not perform raw storage writes outside `UploadService`.
- The upload layer remains queue-agnostic; queue-specific retry/failure handling belongs in the job layer.

## Temporary File Rules

- Temporary files are allowed only for processing imported or remote files.
- Temporary storage is never a final destination for document persistence.
- Temp files should be local, ephemeral, and created through shared helper logic where possible.

## Enforcement

Before adding new upload-related code, verify that:
- the new flow uses `UploadService` for writes
- no new `Storage::disk(...)->put(...)` or `storeAs()` calls are introduced
- tenant path normalization still follows the contract
- signed access uses temporary signed URLs or streaming

This boundary document is the operational complement to `STABILIZATION_BASELINE.md`.
