<?php

namespace App\Jobs;

use App\Models\Document;
use App\Services\Signature\DocumentSignatureService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateAuditCertificateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Document $document
    ) {}

    public function handle(DocumentSignatureService $service): void
    {
        $service->generateAuditCertificate($this->document);
        
        $service->logEvent($this->document, 'audit_certificate_generated');
    }
}
