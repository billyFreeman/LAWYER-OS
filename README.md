# LexMorocco

Practice management for Moroccan law firms: clients, cases, hearings, documents, invoices and expenses in one application, with an AI pipeline that reads scanned court papers and pulls the case data out of them.

Laravel 12, Livewire, MySQL, Redis queues. Arabic and English interface, RTL supported.

## What it does

- **Clients**: client records with types, duplicate detection, avatars, and secure streaming of client files.
- **Cases**: case files with parties, claims, custom fields, events and per-case billing.
- **Hearings and calendar**: hearing scheduling, court day view, hearing outcomes, reminders, and a calendar with drag-to-reschedule.
- **Documents**: a document workspace, template-based generation, PDF rendering, signed download links, and an e-signature flow with a public signing wizard and a public verification page.
- **Money**: invoices with PDF output, payments, case expenses, and a financial workspace with reports.
- **Plans and subscriptions**: plans, subscriptions, billing invoices, and per-plan feature gating.
- **Super admin**: tenant approval and rejection, plus AI usage analytics.
- **AI**: OCR of scanned documents, structured extraction, document drafting and clause generation, a review screen where the lawyer confirms what the model extracted, and a daily briefing.

## Repository layout

| Path | What is there |
| --- | --- |
| `app/` | Application code: models, services, jobs, Livewire components, policies, HTTP layer |
| `config/` | Configuration, including the AI provider, queues, feature flags and legal prompts |
| `database/` | Migrations, factories and seeders (Moroccan courts, plans, document templates) |
| `deployment/` | Supervisor unit for the queue workers |
| `docs/` | Architecture notes and the Postman collection for the API. Not loaded by the app |
| `lang/` | Arabic and English translations |
| `python/ocr_worker/` | The OCR worker that `OCRPipelineService` runs as a subprocess |
| `resources/` | Blade and Livewire views, plus the Vite entry points |
| `routes/` | Web routes and the versioned API routes |
| `tests/` | PHPUnit feature tests |

## Documentation

`docs/architecture/` holds the notes that explain how the system is put together:

- `queue-and-async-processing.md`: the queue topology, what runs on each queue, retries, backoff and the failure path.
- `litigation-command-center.md`: hearings, deadlines, the calendar event store and the procedural rules.
- `daily-briefing-engine.md`: the briefing aggregator and the deterministic rule engine behind it.
- `stabilization-baseline.md` and `upload-boundaries.md`: the upload and storage rules every write path follows.

`docs/Lawyer_SaaS.postman_collection.json` is the collection for the `/api/v1` endpoints.

## Architecture

Standard Laravel layering: controller or Livewire component → service → repository → model, with form requests, policies, enums, events and listeners, and queued jobs.

**Multi-tenancy.** One database, `tenant_id` on the tenant-scoped tables, a `BelongsToTenant` trait with a global scope, a `set.tenant` middleware that resolves the tenant from the logged-in user, and a `TenantAwareJob` trait that restores tenant context inside queued jobs. A `super_admin` role manages tenants from outside the normal scope.

**Queues.** Jobs run on named queues: `high`, `notifications`, `documents`, `analytics`, `ai`. Redis is the default queue, cache and session driver, and Horizon is available for monitoring. `config/queues.php` holds the queue definitions; `config/features.php` holds the feature flags (mobile API, Redis AI queue, websockets, signed URLs, Meilisearch, all off by default). `deployment/supervisor/lexmorocco-worker.conf` is the supervisor unit used in production: eight `queue:work` processes over those five queues.

**Storage boundaries.** `docs/architecture/upload-boundaries.md` sets out the rule that all upload writes go through `App\Services\Upload\UploadService`, so tenant-scoped paths and storage rules stay in one place.

**AI.** `AIOrchestratorService` sits in front of `AIProviderManager`, which resolves a provider: `GeminiProvider` (Google Generative Language API, `gemini-2.5-flash` by default) or `FakeAIProvider` for local work and tests. Structured extraction uses the API's `responseSchema`, so the model returns JSON in a fixed shape instead of prose. OCR text passes through `PromptSanitizerService` before it reaches the model, `AIUsageLimiter` enforces per-tenant quotas, and requests are recorded in `ai_request_logs`, with generation and approval audits alongside.

## The document pipeline

This is the part worth reading.

1. A document is uploaded and `ProcessDocumentOCRJob` picks it up on the `ai` queue.
2. `UploadService` resolves a local path for the file, and `AIUsageLimiter` checks the tenant's quota.
3. `OCRPipelineService` runs the Python worker as a subprocess:

   ```
   python python/ocr_worker/main.py --file <path> --lang ara+fra
   ```

   It uses `Symfony\Component\Process\Process` with an argument array, so nothing is shell-interpolated, with a 180 second timeout.
4. `python/ocr_worker/main.py` preprocesses the image with OpenCV (grayscale, Gaussian blur, Otsu threshold, deskew by `minAreaRect`), runs Tesseract with the `ara+fra` language pair, and returns the mean word confidence from `image_to_data`. PDFs that already carry a text layer are read with `pypdf` instead of OCR. It prints one JSON object: `{text, confidence, pages, detected_language}`.
5. The text is sanitized and stored on the document, together with the confidence, the page list and the detected language.
6. `AnalyzeLegalDocumentJob` sends the text to Gemini with a JSON schema and gets back structured entities: the parties and their lawyers, CIN, court, chamber, case number, judgment number, hearing, filing and judgment dates, amounts, penalties, appeal and execution deadlines, procedural status.
7. `LegalEntityExtractionService` writes the summary in the language the application is running in, formal Moroccan Arabic, French or English, and the rest of the fields come back as structured JSON.
8. Nothing is applied automatically. The extraction lands in a review screen, the lawyer confirms or corrects the fields, and the confirmation is written to an audit table.

## Requirements

- PHP 8.2+ and Composer
- Node 20+ and npm
- MySQL 8 (the app also runs on SQLite if you change `DB_CONNECTION`, but MySQL is what it is built against)
- Redis for queues, cache and sessions
- Python 3.9+ with `pytesseract`, `opencv-python`, `Pillow`, `numpy` and `pypdf` (see `python/ocr_worker/requirements.txt`)
- The Tesseract binary with Arabic and French language data (`tesseract-ocr`, `tesseract-ocr-ara`, `tesseract-ocr-fra` on Debian and Ubuntu)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

`migrate --seed` creates demo accounts: a super admin, a tenant admin, a lawyer and a client. Their passwords are not fixed. Each account reads an env var (`SEED_SUPER_ADMIN_PASSWORD`, `SEED_TENANT_ADMIN_PASSWORD`, `SEED_LAWYER_PASSWORD`, `SEED_CLIENT_PASSWORD`) and, when that is unset, generates a random password and prints it once while the seeder runs, so copy it from the terminal. The seeders refuse to run when `APP_ENV` is production.

Queue workers, in a second terminal:

```bash
php artisan queue:work redis --queue=high,notifications,documents,analytics,ai --sleep=3 --tries=3
# or, with Horizon installed and configured:
php artisan horizon
```

## Configuration

The values that matter beyond the Laravel defaults:

| Variable | Purpose |
| --- | --- |
| `AI_PROVIDER` | `gemini` (default) or `fake` |
| `GEMINI_API_KEY` | Google AI Studio key used by the Gemini provider |
| `PYTHON_PATH` | Python interpreter for the OCR worker, for example `/usr/bin/python3`. Defaults to `python`. |
| `DB_*`, `REDIS_*` | Database and queue, cache and session connections |
| `FEATURE_MOBILE_API` | Turns on the `/api/v1` routes (Sanctum) |
| `FEATURE_REDIS_AI_QUEUE`, `FEATURE_WEBSOCKETS`, `FEATURE_SIGNED_URLS`, `FEATURE_MEILISEARCH`, `FEATURE_HORIZON` | Optional subsystems, all off by default |

## API

A JSON API for a mobile client lives under `/api/v1`, behind `FEATURE_MOBILE_API`. It covers authentication (Sanctum), dashboard statistics, hearings, the document vault, uploads, AI job polling, clients, cases, document generation and preview, AI document intelligence, tasks, notifications and invoices. It is disabled by default.

## Tests

```bash
php artisan test
```

Feature tests cover authentication, clients, cases, tasks, invoices, notifications, the onboarding wizard and the AI endpoints.

## What is finished and what is not

Working: the web application end to end: clients, cases, hearings, documents, invoices, expenses, subscriptions, the signature flow, and the OCR to Gemini extraction pipeline with human review.

Not finished, or deliberately limited:

- The OCR worker is a one-shot CLI script called per file, not a long-running service. There is no worker pool in front of it.
- Scanned PDFs fall back to OCR on the first page only. A PDF that fails both the text layer and OCR returns placeholder text instead of failing loudly.
- The mobile API is complete enough to run a client against, but it is off by default and no released app uses it yet.
- Billing runs against a mock checkout. No live payment gateway is wired in.
- Notifications are in-app and email, and hearing reminders go out on those channels. WhatsApp is a stub: `toWhatsApp()` returns an empty array, the delivery status is modelled, and no WhatsApp Business API driver is wired up.
- Planned, not built: a WhatsApp channel connected to the AI, so it answers clients' questions directly and reminds the lawyer of the agenda when a hearing or a deadline falls due. Nothing of that exists yet. The AI answers inside the app, not on WhatsApp, and no reminder is delivered over WhatsApp.
- No CI pipeline is committed.
