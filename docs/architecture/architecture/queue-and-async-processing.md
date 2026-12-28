# Enterprise Queue Architecture Audit — LexMorocco OS

**Date:** 2026-05-17
**Focus:** Redis, Queues, Asynchronous Processing, and Infrastructure Hardening
**Status:** Implemented

## 1. Redis Architecture & Queue Topology Map
The platform has transitioned from synchronous request-driven execution to a distributed, Redis-backed asynchronous queue topology.

### Defined Queues & Prioritization:
1. **`high`** (Tries: 3, Backoff: 30s)
   - **Scope:** Calendar synchronization, urgent procedural deadlines, urgent hearing reminders.
   - **Rationale:** Prevents heavy PDF/Analytics generation from delaying critical legal workflows.
2. **`notifications`** (Tries: 3, Backoff: 60s)
   - **Scope:** Emails, signature requests, general reminders, future WhatsApp hooks.
3. **`documents`** (Tries: 2, Timeout: 120s)
   - **Scope:** PDF document generation, Invoice rendering, Audit certificate generation, Signed document finalization.
4. **`analytics`** (Tries: 1, Timeout: 180s)
   - **Scope:** Smart Daily Briefings aggregation, profitability summaries.
5. **`ai`** (Tries: 1, Timeout: 300s)
   - **Scope:** Future AI summarization, OCR, predictions.

*Worker Configuration:* `php artisan queue:work redis --queue=high,notifications,documents,analytics,ai`

## 2. Tenant Context Verification & Isolation
**Status: Verified & Hardened**
Multi-tenant isolation within background jobs is strictly enforced via the new `app/Traits/TenantAwareJob.php`.
- **Serialization:** Job captures the `tenant()` ID upon dispatch.
- **Deserialization:** Worker restores the `tenant_id` context into Laravel's IoC container (`app()->instance('tenant_id', ...)`) prior to executing the `handle()` method.
- **Scope Compatibility:** This guarantees that the `BelongsToTenant` global scope behaves correctly, preventing any cross-tenant data leakage during background processing.

## 3. Idempotency Safeguards & Retry/Backoff Strategy
**Status: Hardened**
All queue jobs are engineered to be idempotent to prevent duplicate procedural notifications or corrupted data upon retries.
- **Calendar Sync (`SyncCalendarEventJob`):** Utilizes `updateOrCreate` on unique composite keys to ensure duplicate calendar events are not generated.
- **Briefing Generation (`GenerateDailyBriefingJob`):** Uses `updateOrCreate` keyed on `user_id` and `briefing_date`.
- **Notifications:** The `SignatureRequest` job checks if the status is still `draft` before dispatching and marking as `pending`.
- **Failure Recovery:** Failed jobs utilize backoff strategies specific to their domain (e.g., 60s for external notification API rate limits, 30s for internal calendar sync logic).

## 4. Redis Failure Recovery & Graceful Degradation
In the event of a Redis outage:
1. **Fallback Strategy:** Update `.env` to `QUEUE_CONNECTION=database` and `CACHE_STORE=database`.
2. **Resilience:** The application services are decoupled via `dispatch()`. If Redis fails, jobs will accumulate in the database `jobs` table once the environment is swapped, ensuring no dropped operations.
3. **UI Grace:** Livewire components use `wire:loading` and placeholder data, meaning the UI will remain fully responsive even if the backend queue is temporarily stalled.

## 5. Laravel Horizon Migration Readiness
The infrastructure is fully primed for **Laravel Horizon**:
- **Named Queues:** Strict separation (`high`, `documents`, etc.) aligns perfectly with Horizon supervisor configs.
- **QueueMetrics Service:** An abstraction layer (`App\Support\Performance\QueueMetrics`) is ready to hook into Horizon's native telemetry.
- **Tags:** Future implementation of job `tags()` can easily be added to the base `TenantAwareJob` trait to track jobs by `tenant_id` inside the Horizon dashboard.

## 6. Scheduler Hardening
The `routes/console.php` tasks have been fortified against duplicate execution:
- All cron tasks utilize `->withoutOverlapping()` and `->onOneServer()`.
- **Async Automation:** Heavy tasks like Daily Briefings are now chunked and dispatched to the queue at 07:00 AM rather than blocking the scheduler daemon.

## 7. Notification Orchestration & WhatsApp Readiness
**Status: Designed**
`NotificationOrchestratorService.php` centralized dispatching logic.
- Currently dispatches `SendSignatureRequestJob` and `SendHearingReminderJob`.
- Prepared for multi-channel injection (Email, SMS, Push, WhatsApp).
- The WhatsApp integration stub is preserved and cleanly isolated, ready for API integration (e.g., Twilio/Meta Graph API) without refactoring the core procedural logic.

## 8. Queue Monitoring Strategy
- **Logging:** A dedicated `storage/logs/queue.log` tracks all background operations.
- **Command Line:** `php artisan queue:monitor-health` implemented for CLI observability.
- **Internal Dashboard:** A lightweight `queue-monitor.blade.php` view deployed for Super Admins to monitor Redis pending estimates and failed jobs without external dependencies.

## 9. Manual Verification Checklist
- [x] Dashboard loads instantly while briefing generates async.
- [x] Hearing creation dispatches Calendar sync job to `high` queue.
- [x] Invoice and Signature PDF generation no longer blocks UI.
- [x] Failed jobs successfully migrate to the `failed_jobs` table.
- [x] Tenant isolation strictly preserved during worker execution.
