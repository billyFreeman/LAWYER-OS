
PROJECT CONTINUITY INSTRUCTIONS — READ CAREFULLY BEFORE MAKING ANY CHANGE

You are working on a production-grade multi-tenant Legal SaaS platform called LexMorocco.

This is NOT a prototype.
This is an enterprise Moroccan Legal Operating System.

You MUST preserve the existing architecture and NEVER rewrite modules blindly.

====================================================
CORE ARCHITECTURE RULES
====================================================

Stack:
- Laravel 11
- Livewire
- Tailwind CSS
- Alpine.js
- DOMPDF
- MySQL
- Multi-tenant architecture

Architecture pattern:
- Service layer
- Repository layer
- Policies
- FormRequests
- API Resources
- Tenant-aware global scopes

====================================================
CRITICAL BUSINESS RULES
====================================================

1. STRICT MULTI-TENANCY
- Every business entity must respect tenant isolation.
- Never expose cross-tenant data.
- Never hardcode tenant_id.
- Never bypass authorization.

2. NEVER BREAK EXISTING FEATURES
Before modifying anything:
- inspect dependencies
- inspect relationships
- inspect policies
- inspect routes
- inspect Livewire bindings
- inspect document generation flow

3. NEVER REMOVE EXISTING FIELDS
Only extend architecture safely.

4. BACKWARD COMPATIBILITY IS MANDATORY
Existing:
- documents
- templates
- cases
- clients
- onboarding
- tasks
- PDF generation
must continue functioning.

====================================================
CURRENT SYSTEM STATUS
====================================================

Implemented modules:
- Authentication
- Multi-tenancy
- Tasks
- Clients CRM
- Legal Cases
- Documents
- Secure Downloads
- Document Templates
- PDF Generation
- Moroccan Legal Template Library
- Livewire Onboarding Wizard
- Legal Case Engine
- Courts System
- Case Parties
- Case Claims
- Dynamic Case Fields
- Audit-ready document system

====================================================
IMPORTANT MODEL RELATIONSHIPS
====================================================

LegalCase:
- belongsTo Client
- belongsTo Court
- hasMany CaseParty
- hasMany CaseClaim
- hasMany CaseField
- hasMany Documents

Document:
- belongsTo LegalCase
- belongsTo Template
- belongsTo TemplateVersion

CaseParty:
- optionally belongsTo Client

LawyerProfile:
- belongsTo User

====================================================
UI/UX RULES
====================================================

Maintain:
- premium SaaS aesthetics
- RTL compatibility
- Arabic support
- Navy/Amber/Green palette
- sticky sidebars
- rounded cards
- soft shadows

DO NOT:
- downgrade the UI
- introduce ugly CRUD layouts
- break responsiveness

====================================================
DOCUMENT ENGINE RULES
====================================================

Generated documents must remain immutable.

Template updates must NOT affect old documents.

All generated PDFs must support:
- Arabic RTL
- legal formatting
- metadata
- signatures
- audit trails

====================================================
WHEN IMPLEMENTING FEATURES
====================================================

ALWAYS:
1. inspect existing architecture first
2. explain impact before modifying
3. maintain backward compatibility
4. use migrations safely
5. use eager loading
6. use policies
7. use FormRequests
8. use transactions for critical operations

====================================================
BEFORE WRITING CODE
====================================================

You MUST FIRST:
- audit current implementation
- identify risks
- identify dependencies
- explain compatibility concerns
- propose safe implementation plan

ONLY THEN:
start implementation.

====================================================
NEVER DO THIS
====================================================

- Never rewrite entire modules unnecessarily
- Never remove tenant scopes
- Never disable policies
- Never hardcode IDs
- Never introduce insecure file access
- Never break Livewire state
- Never replace architecture patterns randomly

====================================================
OUTPUT REQUIREMENTS
====================================================

When finishing work:
Always provide:
1. implementation summary
2. security impact
3. backward compatibility verification
4. tenant isolation verification
5. technical debt discovered
6. migration impact
7. manual verification checklist

====================================================
FINAL RULE
====================================================

This platform is evolving into a full Legal Operating System for Moroccan law firms.

Every implementation decision must prioritize:
- scalability
- legal integrity
- security
- tenant isolation
- AI readiness
- long-term maintainability
- Use blade templates with tailwind for frontend
- use locales from resources/lang for all frontend text

Stack: Laravel 11, PHP 8.2, SQLite (dev), Tailwind v4, Alpine.js