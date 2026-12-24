# Stabilization Baseline

## Purpose
This document defines the engineering baseline for the upload/storage subsystem and tenant-safe architecture. It is intended to prevent future work from bypassing established abstractions, reintroducing raw storage writes, or breaking tenant isolation.

## Upload Architecture Finalized
- All upload storage operations must go through `App\Services\Upload\UploadService`.
- No direct `Storage::disk(...)->put(...)` calls should be added outside `UploadService` in upload-related flows.
- `UploadService` is the single source of truth for:
  - generating tenant-scoped storage paths
  - validating upload security rules
  - storing uploaded files, raw content, and local-path imports
  - centralized logging and monitoring of disk writes
  - wrapping filesystem failures in `UploadStorageException`
- If a new upload flow is added, it must use `UploadService` and not the filesystem or storage facade directly.

## Queue Strategy
- UploadService must remain queue-agnostic. It should not depend on Horizon, websocket hooks, or queue-specific assumptions.
- Queue jobs may use `UploadService` for local file preparation, raw content writing, or processing input/output paths.
- Job classes can dispatch processing pipelines, but should not perform raw storage writes outside `UploadService`.
- Retry and failure handling is handled at the job layer; `UploadService` only provides deterministic storage operations and error wrapping.

## Storage Strategy
- The storage resolver abstraction is the only valid way to map logical categories to disks.
- Tenant storage must be isolated by using generated paths like `tenants/{tenant_id}/{category}/{filename}`.
- Uploaded files should be treated as immutable after persistence.
- File replacements should generate a new path/version rather than overwriting existing content when possible.
- Storage provider migration (local -> S3 or alternative) must be handled through config and `StorageResolverService`.
- Low-level storage errors are wrapped in `UploadStorageException` so controllers/jobs do not depend on provider internals.
- `UploadService` may download non-local files to a temporary local path for processing, but raw persistence must still use the shared write helper.

## API Conventions
- Public upload APIs should accept only validated inputs and delegate persistence to `UploadService`.
- File/category metadata should be computed in a consistent way before storage and stored separately from the path.
- API code must not build storage paths manually or rely on hardcoded tenant directories.
- Validation should use upload security services and configuration values, not ad-hoc path or extension logic.
- Temporary file access should use signed URLs or controlled streaming endpoints.
- Public permanent URLs for sensitive tenant documents are prohibited.
- Any audit/trace logs for uploads should include: `tenant_id`, `disk`, `path`, `mime`, `size`, and `source`.

## Logging
- Logs must never include raw document contents, extracted OCR text, or personally sensitive legal data.
- Logging should be sufficient for auditing upload flows while preserving tenant privacy and compliance.

## Tenant Isolation Guarantees
- Tenant isolation is enforced by path generation and access control, not by trusting client-supplied paths.
- Storage paths for uploads are tenant-scoped and derived from the tenant context.
- Access to uploaded files must validate tenant ownership before returning or downloading content.
- Cross-tenant access must always be rejected or return a safe failure response.
- No direct storage path resolution should be allowed from user input without tenant-aware normalization.

## Migration Constraints
- Existing data must remain accessible through the current resolver and path conventions until a migration is explicitly designed.
- New storage providers may be introduced via configuration only; application code should not require provider-specific branches.
- UploadService must continue to support local storage and shared hosting deployment as the primary baseline.
- Any migration to cloud storage must preserve tenant path semantics and use the shared service wrapper.

## Feature Flag Governance
- Infrastructure-dependent features (Redis, Horizon, S3, OCR providers) must be protected by feature flags.
- New infrastructure layers should degrade gracefully when disabled.
- Shared hosting compatibility remains the default operational baseline.

## Shared Hosting Assumptions
- The system must be stable on shared hosting without special filesystem features or proprietary drivers.
- Upload flow design assumes available local temporary storage and standard Laravel filesystem drivers.
- No feature should require persistent supervisor or queue worker behavior beyond what a shared host can reasonably provide.
- Logging must remain lightweight and compatible with standard application log sinks.

## Engineering Constitution
- Before adding or modifying upload/storage code, verify whether the change can be implemented using `UploadService`.
- If the change would require direct filesystem access, pause and update the upload abstraction instead.
- Treat `UploadService` as the canonical enforcement point for upload security, tenant isolation, and write semantics.
- Preserve backward compatibility by keeping existing storage behavior intact unless a migration is explicitly scoped.
- This file is the stabilization baseline. Changes to the upload/storage architecture should be rare, intentional, and documented.
