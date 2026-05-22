<?php

namespace App\Livewire;

use App\Models\DocumentSignature;
use App\Services\Signature\DocumentSignatureService;
use Livewire\Component;

class SignatureVerification extends Component
{
    public $hash;
    public $signature;
    public $isValid = false;
    public $integrityCheck = false;

    public function mount($hash)
    {
        $this->hash = $hash;
        $this->signature = DocumentSignature::where('signature_hash', $hash)
            ->with(['document', 'request'])
            ->first();

        if ($this->signature) {
            $this->isValid = true;
            
            // Perform live integrity check
            $service = app(DocumentSignatureService::class);
            $this->integrityCheck = $service->verifyIntegrity($this->signature);
            
            $service->logEvent($this->signature->document, 'verified', [
                'hash' => $hash,
                'result' => $this->integrityCheck
            ]);
        }
    }

    public function render()
    {
        return view('livewire.signature-verification')
            ->layout('layouts.guest');
    }
}
