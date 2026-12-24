🚀 Execution Spec for AI Agent (Legal SaaS)
🎯 1. Project Goal (Short for AI)

Build a multi-tenant Legal SaaS platform where lawyers can manage clients, cases, tasks, documents, and invoices with secure client access.

🧱 2. System Modules (Atomic for AI)

⚠️ مهم: كل Module = Feature مستقل

🧩 Module 1: Authentication System
Tasks:
Setup Laravel auth with Sanctum
Create roles: admin, lawyer, client
API:
POST /api/register
POST /api/login
GET /api/me
🧩 Module 2: Multi-Tenancy
Tasks:
Create tenants table
Add tenant_id to all models
Middleware:
SetTenantFromUser
🧩 Module 3: Client Management
Tasks:
CRUD Clients
API + Validation
Relation: Client → Cases
🧩 Module 4: Case Management
Tasks:
CRUD Cases
Status enum
Link to client
🧩 Module 5: Task Management
Tasks:
CRUD Tasks
Assign to user
Priority + due_date
Auto reminders (queue)
🧩 Module 6: Document System
Tasks:
Upload files (S3 أو local)
Secure access
Generate temporary URLs
🧩 Module 7: Invoice System
Tasks:
Create invoices
Link to client/case
Status tracking
🧩 Module 8: Payments Integration
Tasks:
Integrate Stripe
Webhook endpoint:
POST /api/webhooks/stripe
🧩 Module 9: Notifications
Tasks:
Email notifications
SMS (optional)
In-app notifications table
🧩 Module 10: Client Portal
Tasks:
Client login
View:
Cases
Documents
Invoices
🗂️ 3. Folder Structure (IMPORTANT FOR AI)
app/
 ├── Models/
 ├── Http/
 │   ├── Controllers/
 │   ├── Requests/
 │   └── Middleware/
 ├── Services/
 ├── Repositories/
 ├── Jobs/
 ├── Notifications/
🔌 4. API Contract Rules
Use JSON only
Status codes:
200 OK
201 Created
422 Validation Error
Response format:
{
  "success": true,
  "data": {},
  "message": ""
}
🧠 5. Agent Instructions (CRITICAL)

عطي هاد التعليمات للـ antigravity:

🧾 Prompt أساسي:
You are a senior Laravel architect.

Build a multi-tenant Legal SaaS platform using Laravel.

Rules:
- Use service layer (no fat controllers)
- Use FormRequest for validation
- Use resource classes for API responses
- Each module must be isolated
- Use migrations and seeders
- Write clean, scalable code
⚙️ 6. Development Phases (Agent Roadmap)
✅ Phase 1 (MVP – MUST BUILD FIRST)
Auth
Clients
Cases
Tasks
Documents (basic)
Client Portal (view only)
⚡ Phase 2
Invoices
Payments
Notifications
Workflow automation
🧠 Phase 3
AI
Analytics
Integrations
🔥 7. Smart Tips (من تجربة)
❌ ما تديرش:
تطلب من AI يبني كلشي دفعة وحدة
✅ دير:
كل Module بوحدو
Verify كل Feature
دير commits صغار
💣 8. Pro Move (غادي يفرق معاك بزاف)

قول للـ Agent:

Generate also:
- API documentation (Swagger)
- Postman collection
- Seed fake data for testing

---
---

# 🏛️ CTO Review: Technical Specification & Walkthrough

## 1. Executive Summary

The Legal SaaS Platform (LexMorocco) is a modern, enterprise-grade, multi-tenant web application designed to help law firms manage their entire operational workflow — from client intake to case resolution and billing. The platform enforces strict tenant isolation, allowing multiple law firms to operate on shared infrastructure while safeguarding data, documents, and communications completely.

---

## 2. Technical Architecture & Stack

### 2.1 Core Technologies
| Layer | Technology |
|---|---|
| Backend | Laravel 11.x (PHP 8.2+) |
| Database | SQLite (MVP/Local), MySQL/PostgreSQL (Production) |
| Frontend Templating | Laravel Blade |
| UI Design System | Tailwind CSS v4 |
| Frontend State | Alpine.js (CDN), Vanilla JS |
| Authentication | Laravel Sanctum (API + Session) |
| Async Processing | Laravel Queues (`database` driver) |
| Routing | Multi-locale prefix (`/{locale}/...`) |

### 2.2 Design Pattern: Service-Repository
The application enforces a strict **3-layer architecture** to prevent fat controllers and keep code testable:

```
HTTP Request
    ↓
Controller         → Thin. Only: Auth check, FormRequest validate, call Service, return response.
    ↓
Service Layer      → All business logic, event dispatch, activity logging.
    ↓
Repository Layer   → All DB queries, filters, pagination.
    ↓
Eloquent Model     → Schema definition, relations, scopes, traits.
```

### 2.3 Multi-Tenancy Engine
The platform uses a **Single-Database Multi-Tenancy** model, keeping infra lean while ensuring strict isolation:

| Mechanism | Description |
|---|---|
| `TenantScope` | Laravel Global Scope auto-injecting `WHERE tenant_id = ?` on all queries |
| `SetTenantFromUser` Middleware | Binds `tenant_id` to the service container on each request |
| `BelongsToTenant` Trait | Auto-stamps `tenant_id` on model `creating` lifecycle hook |
| `tenant()` Helper | Safe fallback: checks container binding → falls back to `auth()->user()->tenant_id` |
| Super Admin Bypass | `super_admin` role bypasses tenant enforcement to manage all firms globally |

### 2.4 Security & Authorization
- **RBAC via Policies:** Roles (`super_admin`, `admin`, `lawyer`, `client`) enforced through dedicated Laravel Policy classes per model.
- **FormRequest Validation:** All inputs validated and sanitized before reaching the service layer.
- **CSRF Protection:** All Blade forms use `@csrf`. All Alpine.js API calls include `X-CSRF-TOKEN` header with `credentials: 'same-origin'`.
- **Tenant Verification Middleware:** `EnsureTenantIsVerified` blocks access for tenants with `status != approved`.

---

## 3. System Walkthrough: End-to-End Flows

### 3.1 Authentication & Tenant Resolution
1. User submits login form → `AuthController` validates credentials.
2. `SetTenantFromUser` middleware fires on every protected request.
3. The user's `tenant_id` is bound to `app('tenant_id')` in the service container.
4. The global `TenantScope` automatically scopes ALL subsequent queries to that firm's data.
5. Super Admins (`role = super_admin`) skip this binding and see all tenant data.

### 3.2 Client & Case Management
1. Lawyer navigates to **Client CRM** → Paginated, searchable table of firm clients.
2. **Create Client:** Modal (no page reload) submits to `ClientController@store` → `tenant_id` auto-stamped.
3. **Edit Client:** Dedicated full-page form (`clients/edit.blade.php`) with all fields pre-filled.
4. **Cases:** Full CRUD with `LegalCaseService`, eager-loaded client data to prevent N+1 queries.
5. Activity logging writes every create/update action to the `task_activities` table.

### 3.3 Task Management & Event-Driven Notifications
1. Lawyer creates a task and assigns it to a colleague.
2. `TaskService@create` stamps `tenant_id`, stores the task, logs activity.
3. `TaskAssigned` event is dispatched → `SendTaskAssignedNotification` listener picks it up.
4. `TaskAssignedNotification` (implements `ShouldQueue`, `tries=3`, `backoff=10s`) is pushed to the **jobs** table.
5. Queue Worker (`php artisan queue:work`) processes the job → notification written to `notifications` table.
6. The **Notification Bell UI** (Alpine.js component in the navbar) polls `/api/v1/notifications` every **30 seconds**.
7. Assignee sees the red badge increment → clicks to open the dropdown → clicks to mark as read and navigate to the task.

**Notification Bell Architecture:**
```
Alpine.js Component
  ├── State: notifications[], unreadCount, isOpen, isFetching
  ├── Init: fetchNotifications() + setInterval(30s)
  ├── fetchLock: prevents overlapping API calls
  ├── markAsRead(): optimistic UI update → PATCH /api/v1/notifications/{id}/mark-as-read
  ├── markAllAsRead(): optimistic reset → PATCH /api/v1/notifications/mark-all-as-read
  └── UX: ESC key dismiss, click-outside dismiss, fade+scale transitions
```

---

## 4. Feature Implementation Status

### ✅ Completed (MVP Core)
| # | Feature | Status |
|---|---|---|
| 1 | Architecture (Service-Repository Pattern) | ✅ Done |
| 2 | Multi-Tenancy (`TenantScope`, `BelongsToTenant`) | ✅ Done |
| 3 | Authentication & Roles (Sanctum, RBAC) | ✅ Done |
| 4 | Security Hardening (Policies, Middleware) | ✅ Done |
| 5 | Database Migrations & Schema | ✅ Done |
| 6 | Cases: Full Backend CRUD + Policies + API | ✅ Done |
| 7 | Cases: Full Frontend (Index, Show, Create, Edit) | ✅ Done |
| 8 | Tasks: Full Backend CRUD + Filters + Overdue Cron | ✅ Done |
| 9 | Tasks: Full Frontend (Index, Show, Create, Edit) | ✅ Done |
| 10 | Clients: Full Backend CRUD + Search | ✅ Done |
| 11 | Clients: Full Frontend (Index, Show, Create Modal, Edit Page) | ✅ Done |
| 12 | Dashboard UI (KPIs, Activity Table, Charts) | ✅ Done |
| 13 | Performance Optimization (Eager Loading, Pagination, DB Indexes) | ✅ Done |
| 14 | Notification System Backend (Queue, Schema, Controller) | ✅ Done |
| 15 | Notification Events & Listeners (`TaskAssigned`, `TaskCompleted`) | ✅ Done |
| 16 | Notification Frontend UI (Alpine.js Bell, Dropdown, Polling) | ✅ Done |
| 17 | Multi-locale Routing (`/en/`, `/fr/`, `/ar/`) | ✅ Done |

### ⏳ Pending (Immediate Backlog)
| # | Feature | Priority |
|---|---|---|
| 1 | Automated Reminder Cron Jobs (Due Date Alerts) | 🔴 High |
| 2 | Subscription & Onboarding Flow (Tenant Approval) | 🔴 High |
| 3 | Feature & Unit Tests (TenantScope, Policies) | 🟡 Medium |

---

## 5. Full Product Roadmap

### 🟢 Phase 1 — MVP Finalization (Current)
**Goal:** A stable, production-hardened core for internal firm operations.
- Complete automated reminder cron jobs.
- Finalize tenant onboarding & subscription flow.
- Write a complete test suite for all critical paths.
- Switch DB driver to MySQL for production.

### 🔵 Phase 2 — Growth & Monetization
**Goal:** Revenue generation and full firm workflow digitization.
- **Invoice System:** PDF invoice generation, link to Client/Case, status tracking (Draft/Sent/Paid).
- **Payments Integration:** Stripe checkout + `POST /api/webhooks/stripe` for payment events and SaaS subscription billing.
- **Document Management:** Secure S3/local file uploads, folder structures, temporary signed URLs, and virus scanning.
- **Email Channels:** Activate mail driver on all notifications (task reminders, invoice sent, payment received).

### 🟣 Phase 3 — Scale & Intelligence
**Goal:** Enterprise-level competitive differentiation.
- **Client Portal:** Dedicated, secure client login to view own Cases, Documents, and Invoices + online payment.
- **Workflow Automation:** Configurable rules engine (e.g., "Close Case → Auto-generate Invoice → Notify Lawyer").
- **AI Features:** Legal document summarization, smart case analytics, AI task prioritization by deadline + complexity.
- **API Documentation:** Swagger/OpenAPI spec + Postman collection + demo seeder for partner integrations.
- **Analytics Dashboard:** Firm-level KPIs, revenue charts, case win rates, lawyer performance metrics.

---

## 6. Running the System Locally

```bash
# 1. Start the full dev environment (server + queue + logs + vite)
composer run dev

# Or individually:
php artisan serve          # Web server
php artisan queue:work     # ⚠️ REQUIRED for notifications to process
npm run dev                # Frontend assets

# 2. Check notification queue health
php artisan tinker --execute="echo DB::table('jobs')->count() . ' pending jobs';"

# 3. Process all queued jobs manually
php artisan queue:work --stop-when-empty
```

> ⚠️ **Important for Notifications:** The Queue Worker (`php artisan queue:work`) must be running at all times in development. In production, this should be managed by a process supervisor (e.g., **Supervisor** on Linux, or a Laravel Forge Queue Worker configuration).
