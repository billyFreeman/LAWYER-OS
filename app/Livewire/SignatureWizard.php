<?php

namespace App\Livewire;

use App\Models\SignatureRequest;
use App\Services\OtpVerificationService;
use App\Services\Signature\DocumentSignatureService;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class SignatureWizard extends Component
{
    public $token;
    public $request;
    public $step = 'init'; // init, otp, review, sign, success, error
    
    public $otp;
    public $otpSent = false;
    public $otpVerified = false;
    
    public $signatureData;
    public $signatureType = 'drawn';
    
    public $error;

    public function mount(SignatureRequest $signatureRequest)
    {
        $this->request = $signatureRequest;
        $this->token = $signatureRequest->token;

        if ($this->request->isExpired()) {
            $this->step = 'error';
            $this->error = 'هذا الرابط منتهي الصلاحية.';
            return;
        }

        // Check signing order
        $service = app(DocumentSignatureService::class);
        if (!$service->isAllowedToSign($this->request)) {
            $this->step = 'error';
            $this->error = 'يرجى الانتظار حتى يقوم الموقعون السابقون بإتمام العملية.';
            return;
        }

        $this->step = $this->request->verification_method === 'email' ? 'review' : 'otp';
        
        if ($this->step === 'otp') {
            $this->sendOtp();
        }
    }

    public function sendOtp()
    {
        $service = app(OtpVerificationService::class);
        $otpCode = $service->generateOtp($this->request->token);
        
        // Log OTP to system log for dev/testing if SMS is not integrated
        Log::info("OTP for signature request {$this->request->uuid}: {$otpCode}");
        
        $this->otpSent = true;
        
        // In production, trigger SMS/Email notification here
    }

    public function verifyOtp()
    {
        $service = app(OtpVerificationService::class);
        if ($service->verifyOtp($this->request->token, $this->otp)) {
            $this->otpVerified = true;
            $this->step = 'review';
        } else {
            $this->addError('otp', 'رمز التحقق غير صحيح.');
        }
    }

    public function completeReview()
    {
        $this->step = 'sign';
    }

    public function submitSignature(DocumentSignatureService $service)
    {
        try {
            $service->signDocument($this->request, [
                'signature_data' => $this->signatureData,
                'signature_type' => $this->signatureType,
                'verification_code' => $this->otp,
                'device_fingerprint' => request()->userAgent(),
            ]);

            $this->step = 'success';
        } catch (\Exception $e) {
            $this->addError('signature', 'حدث خطأ أثناء حفظ التوقيع: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.signature-wizard')
            ->layout('layouts.guest'); // Use a clean guest layout
    }
}
