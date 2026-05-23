<?php

use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect('/en/dashboard');
});

Route::group(['prefix' => '{locale}', 'middleware' => 'setlocale'], function () {
    // 🔒 Auth Routes
    Route::get('/login', [\App\Http\Controllers\Auth\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'login']);
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout');

    Route::get('/register', \App\Livewire\Auth\OnboardingWizard::class)->name('register');
    
    Route::get('/unverified', function () {
        return view('auth.unverified');
    })->name('verification.notice');

    Route::get('/forgot-password', [\App\Http\Controllers\Auth\AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\AuthController::class, 'forgotPassword'])->name('password.email');

    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\AuthController::class, 'resetPassword'])->name('password.update');

    // 📊 Dashboard & Features (Protected)
    Route::middleware(['auth', 'set.tenant', 'onboarding.completed', 'verified.tenant'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // 👥 Clients CRM
        Route::patch('/clients/{id}/restore', [\App\Http\Controllers\Web\ClientController::class, 'restore'])->name('clients.restore');
        Route::get('/clients/{client}/secure-file', [\App\Http\Controllers\Web\ClientController::class, 'streamSecureFile'])->name('clients.secure-file');
        Route::resource('clients', \App\Http\Controllers\Web\ClientController::class);
        Route::post('/clients/{client}/cases', [\App\Http\Controllers\Web\ClientController::class, 'storeCase'])->name('clients.cases.store');
        
        // ⚖️ Case Tracking
        Route::post('/cases/{case}/generate-document', [\App\Http\Controllers\Web\LegalCaseController::class, 'generateDocument'])->name('cases.generate-document');
        Route::resource('cases', \App\Http\Controllers\Web\LegalCaseController::class);
        Route::get('/cases/billing/{billing}/download', [\App\Http\Controllers\CaseBillingController::class, 'downloadPdf'])->name('cases.billing.download');
        Route::get('/cases/billing/{billing}/show', [\App\Http\Controllers\CaseBillingController::class, 'show'])->name('cases.billing.show');
        // ✅ Tasks
        Route::get('/tasks', [\App\Http\Controllers\Web\TaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/create', [\App\Http\Controllers\Web\TaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [\App\Http\Controllers\Web\TaskController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/{task}', [\App\Http\Controllers\Web\TaskController::class, 'show'])->name('tasks.show');
        Route::get('/tasks/{task}/edit', [\App\Http\Controllers\Web\TaskController::class, 'edit'])->name('tasks.edit');
        Route::put('/tasks/{task}', [\App\Http\Controllers\Web\TaskController::class, 'update'])->name('tasks.update');
        Route::patch('/tasks/{task}/complete', [\App\Http\Controllers\Web\TaskController::class, 'complete'])->name('tasks.complete');

        // 📅 Hearings & Court Calendar
        Route::get('/hearings/calendar', [\App\Http\Controllers\Web\HearingController::class, 'calendar'])->name('hearings.calendar');
        Route::post('/hearings/{hearing}/complete', [\App\Http\Controllers\Web\HearingController::class, 'complete'])->name('hearings.complete');
        Route::resource('hearings', \App\Http\Controllers\Web\HearingController::class);

        // ⚖️ Litigation Command Center — Calendar Engine
        Route::prefix('calendar')->name('calendar.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Web\CalendarController::class, 'index'])->name('index');
            Route::get('/events', [\App\Http\Controllers\Web\CalendarController::class, 'events'])->name('events');
            Route::get('/summary', [\App\Http\Controllers\Web\CalendarController::class, 'summary'])->name('summary');
            Route::get('/{event}/detail', [\App\Http\Controllers\Web\CalendarController::class, 'getEventDetail'])->name('detail');
            Route::patch('/{event}/move', [\App\Http\Controllers\Web\CalendarController::class, 'updateEvent'])->name('move');
            Route::post('/{event}/complete', [\App\Http\Controllers\Web\CalendarController::class, 'completeEvent'])->name('complete');
            Route::post('/hearings/{hearing}/outcome', [\App\Http\Controllers\Web\CalendarController::class, 'updateHearingOutcome'])->name('hearing.outcome');
        });

        // 🧾 Invoices
        Route::get('/invoices/{invoice}/pdf/download', [\App\Http\Controllers\Web\InvoiceController::class, 'downloadPdf'])->name('invoices.pdf.download');
        Route::get('/invoices/{invoice}/pdf/stream',   [\App\Http\Controllers\Web\InvoiceController::class, 'streamPdf'])->name('invoices.pdf.stream');
        Route::post('/invoices/{invoice}/send',      [\App\Http\Controllers\Web\InvoiceController::class, 'send'])->name('invoices.send');
        Route::post('/invoices/{invoice}/mark-paid', [\App\Http\Controllers\Web\InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
        
        Route::post('/invoices/{invoice}/payments', [\App\Http\Controllers\Web\PaymentController::class, 'store'])->name('invoices.payments.store');
        Route::delete('/invoices/{invoice}/payments/{payment}', [\App\Http\Controllers\Web\PaymentController::class, 'destroy'])->name('invoices.payments.destroy');

        // 📁 Documents Workspace & Library
        Route::get('/documents', [\App\Http\Controllers\Web\DocumentController::class, 'workspace'])->name('documents.workspace');
        Route::get('/documents/generate', [\App\Http\Controllers\Web\DocumentController::class, 'generateWorkspace'])->name('documents.generate');
        Route::get('/documents/create', \App\Livewire\DocumentCreationWizard::class)->name('documents.create');
        Route::get('/settings', \App\Livewire\SettingsPage::class)->name('settings');
        Route::get('/reports', \App\Livewire\ReportsHub::class)->name('reports.index');
        Route::get('/search', \App\Http\Controllers\Web\GlobalSearchController::class)->name('search.global');
        Route::get('/documents/library', [\App\Http\Controllers\Web\DocumentController::class, 'index'])->name('documents.index');
        Route::get('/digital-vault', \App\Livewire\Documents\DigitalVaultWorkspace::class)->name('documents.vault');
        
        // 🤖 Document AI Review & Activity Center
        Route::get('/documents/ai/review/{document}', \App\Livewire\DocumentIntelligenceReview::class)->name('documents.ai.review');
        Route::get('/ai-center', \App\Livewire\AICommandCenter::class)->name('documents.ai.activity');
        
        // 📄 Templates Management
        Route::prefix('documents')->group(function () {
            Route::resource('templates', \App\Http\Controllers\Web\DocumentTemplateController::class);
        });

        // 🛡️ Legal Audit Trails
        Route::get('/audit', [\App\Http\Controllers\Web\LegalAuditController::class, 'index'])->name('audit.index');

        Route::post('/documents', [\App\Http\Controllers\Web\DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}', [\App\Http\Controllers\Web\DocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/download', [\App\Http\Controllers\Web\DocumentController::class, 'download'])->name('documents.download');
        // Signed temporary download route for external access via DocumentUrlService
        Route::get('/documents/{document}/download-signed', [\App\Http\Controllers\Web\DocumentController::class, 'download'])
            ->name('documents.download.signed')
            ->middleware('signed');

        Route::post('/cases/{case}/preview-document', [\App\Http\Controllers\Web\LegalCaseController::class, 'previewDocument'])->name('cases.preview-document');

        Route::resource('invoices', \App\Http\Controllers\Web\InvoiceController::class);

        // 💰 Financial Hub
        Route::prefix('financial')->name('financial.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Web\FinancialController::class, 'workspace'])->name('workspace');
            Route::get('/reports', [\App\Http\Controllers\Web\FinancialController::class, 'reports'])->name('reports');

            // Expense Management (Outcomes section)
            Route::get('/outcomes', [\App\Http\Controllers\Web\FinancialController::class, 'outcomes'])->name('outcomes');
            Route::get('/outcomes/create', fn () => view('financial.expense-form-page'))->name('outcomes.create');
            Route::get('/outcomes/{expense}/edit', fn ($locale, \App\Models\Expense $expense) => view('financial.expense-form-page', ['expenseId' => $expense->id]))->name('outcomes.edit');
        });

        // 🧾 Expense Receipt Download (private disk streaming)
        Route::get('/expenses/{expense}/receipt', [\App\Http\Controllers\Web\ExpenseController::class, 'downloadReceipt'])
            ->name('expenses.receipt.download')
            ->middleware('signed');

        // 🧠 AI Features (Protected, Throttled & Feature-Gated)
        Route::middleware(['throttle:10,1', 'feature:ai_generation'])->prefix('ai')->group(function () {
            Route::post('/autofill/{case}', [\App\Http\Controllers\Web\AIController::class, 'autofill'])->name('ai.autofill');
            Route::post('/clause', [\App\Http\Controllers\Web\AIController::class, 'generateClause'])->name('ai.clause');
            Route::post('/draft', [\App\Http\Controllers\Web\AIController::class, 'generateDraft'])->name('ai.draft');
            Route::get('/status/{id}', [\App\Http\Controllers\Web\AIController::class, 'status'])->name('ai.status');
        });

        // 💳 Billing & Subscriptions
        Route::prefix('billing')->name('billing.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Web\BillingController::class, 'dashboard'])->name('dashboard');
            Route::get('/plans', [\App\Http\Controllers\Web\BillingController::class, 'plans'])->name('plans');
            Route::get('/history', [\App\Http\Controllers\Web\BillingController::class, 'history'])->name('history');
            Route::post('/subscribe/{plan}', [\App\Http\Controllers\Web\BillingController::class, 'subscribe'])->name('subscribe');
            Route::post('/cancel', [\App\Http\Controllers\Web\BillingController::class, 'cancel'])->name('cancel');
            
            // Mock Checkout (Dev only)
            Route::get('/mock-checkout/{invoice}', function(string $locale, \App\Models\BillingInvoice $invoice) {
                return view('billing.mock-checkout', compact('invoice'));
            })->name('mock-checkout');
        });
    });

    // 👑 Super Admin (Tenant Management)
    Route::middleware(['auth', 'role:super_admin'])->group(function () {
        Route::get('/tenants', [\App\Http\Controllers\Web\TenantController::class, 'index'])->name('tenants.index');
        Route::get('/tenants/{id}', [\App\Http\Controllers\Web\TenantController::class, 'show'])->name('tenants.show');
        Route::post('/tenants/{id}/approve', [\App\Http\Controllers\Web\TenantController::class, 'approve'])->name('tenants.approve');
        Route::post('/tenants/{id}/reject', [\App\Http\Controllers\Web\TenantController::class, 'reject'])->name('tenants.reject');
        
        Route::get('/ai-analytics', [\App\Http\Controllers\Web\AIAnalyticsController::class, 'index'])->name('ai.analytics');
    });

    // 🖋️ E-Signature Engine (Public & Private)
    Route::get('/sign/{token}', [\App\Http\Controllers\Web\SignatureController::class, 'sign'])->name('signature.wizard');
    Route::get('/verify/document/{uuid}', [\App\Http\Controllers\Web\SignatureController::class, 'verify'])->name('signature.verify');
    Route::get('/download/signed/{uuid}', [\App\Http\Controllers\Web\SignatureController::class, 'downloadSigned'])->name('signature.download');

    // Protected Signature Management
    Route::middleware(['auth', 'set.tenant', 'onboarding.completed', 'verified.tenant'])->group(function () {
        Route::post('/documents/{document}/request-signature', [\App\Http\Controllers\Web\SignatureController::class, 'request'])->name('signature.request');
    });
});

