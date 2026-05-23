<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\Signature\DocumentSignatureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SignatureController extends Controller
{
    protected $signatureService;

    public function __construct(DocumentSignatureService $signatureService)
    {
        $this->signatureService = $signatureService;
    }

    /**
     * Initiate a signature request for a document.
     */
    public function request(Request $request, string $locale, Document $document)
    {
        $this->authorize('update', $document);

        if ($document->isSigned()) {
            return back()->with('error', 'تم توقيع هذا المستند بالفعل.');
        }

        // Feature Gate check
        $tenant = auth()->user()->tenant;
        if (!$tenant || !$tenant->canUseFeature('e_signature') || $tenant->hasReachedLimit('e_signatures_sent')) {
            return back()->with('error', 'تم الوصول إلى الحد الأقصى للتوقيعات الإلكترونية المسموح بها في خطتك الحالية.');
        }

        $validated = $request->validate([
            'signer_name' => 'required|string|max:255',
            'signer_email' => 'required_without:signer_phone|nullable|email',
            'signer_phone' => 'required_without:signer_email|nullable|string',
            'verification_method' => 'required|in:email,otp_sms',
            'expires_in_days' => 'nullable|integer|min:1|max:30',
        ]);

        $signatureRequest = $this->signatureService->requestSignature($document, $validated);

        // Generate the signature link
        $link = URL::to("/" . $locale . "/sign/" . $signatureRequest->token);

        return back()->with('success', 'تم إرسال طلب التوقيع بنجاح. الرابط: ' . $link);
    }

    /**
     * Display the signature wizard for the signer.
     */
    public function sign(string $locale, string $token)
    {
        $signatureRequest = \App\Models\SignatureRequest::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        if ($signatureRequest->isExpired()) {
            abort(403, 'انتهت صلاحية طلب التوقيع هذا.');
        }

        return view('signatures.wizard', compact('signatureRequest'));
    }

    /**
     * Display the public verification page for a signed document.
     */
    public function verify(string $locale, string $uuid)
    {
        $signature = \App\Models\DocumentSignature::with('document')->where('uuid', $uuid)->firstOrFail();
        
        return view('signatures.verify', compact('signature'));
    }

    /**
     * Download the signed document artifact.
     */
    public function downloadSigned(string $locale, string $uuid)
    {
        $signature = \App\Models\DocumentSignature::with('document')->where('uuid', $uuid)->firstOrFail();
        $path = $signature->storage_path ?? $signature->signed_file_path;

        $upload = app(\App\Services\Upload\UploadService::class);
        if (! $upload->existsOnAny($path)) {
            abort(404, 'الملف غير موجود.');
        }

        $local = $upload->getLocalPathForProcessingAny($path);
        return response()->download($local, "SIGNED_" . $signature->document->name . ".pdf");
    }
}
