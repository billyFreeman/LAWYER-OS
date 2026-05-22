<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\LegalCaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    // ---------------------------------------------------------
    // Public Routes
    // ---------------------------------------------------------
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });
    
    // ---------------------------------------------------------
    // Protected Routes
    // ---------------------------------------------------------
    Route::middleware(['auth:sanctum', \App\Http\Middleware\SetTenantFromUser::class])->group(function () {
        
        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
        
        Route::apiResource('clients', \App\Http\Controllers\Api\V1\ClientController::class);
        Route::apiResource('cases', LegalCaseController::class);
        Route::post('cases/{case}/generate-document', [\App\Http\Controllers\Api\V1\DocumentTemplateController::class, 'generate'])->name('cases.generate-document');
        Route::post('cases/{case}/preview-document',  [\App\Http\Controllers\Api\V1\DocumentTemplateController::class, 'preview'])->name('cases.preview-document');
        
        // ── AI Document Intelligence ────────────────────────────────
        Route::prefix('documents/{document}')->group(function () {
            Route::post('/analyze', [\App\Http\Controllers\Api\V1\AIDocumentIntelligenceController::class, 'analyze'])->name('documents.analyze');
            Route::get('/suggestions', [\App\Http\Controllers\Api\V1\AIDocumentIntelligenceController::class, 'suggestions'])->name('documents.suggestions');
            Route::post('/confirm-cin', [\App\Http\Controllers\Api\V1\AIDocumentIntelligenceController::class, 'confirmCin'])->name('documents.confirm-cin');
            Route::post('/confirm-judgment', [\App\Http\Controllers\Api\V1\AIDocumentIntelligenceController::class, 'confirmJudgment'])->name('documents.confirm-judgment');
        });

        Route::apiResource('tasks', \App\Http\Controllers\Api\V1\TaskController::class);
        
        Route::prefix('notifications')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\V1\NotificationController::class, 'index']);
            Route::patch('/mark-all-as-read', [\App\Http\Controllers\Api\V1\NotificationController::class, 'markAllAsRead']);
            Route::patch('/{id}/mark-as-read', [\App\Http\Controllers\Api\V1\NotificationController::class, 'markAsRead']);
        });
        
        // ── Invoice Module ─────────────────────────────────────────
        Route::apiResource('invoices', \App\Http\Controllers\Api\V1\InvoiceController::class);
        Route::post('invoices/{invoice}/send',      [\App\Http\Controllers\Api\V1\InvoiceController::class, 'send'])->name('invoices.send');
        Route::post('invoices/{invoice}/mark-paid', [\App\Http\Controllers\Api\V1\InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
        Route::get('invoices/{invoice}/pdf-url',    [\App\Http\Controllers\Api\V1\InvoiceController::class, 'pdfUrl'])->name('invoices.pdf-url');
    });
});
