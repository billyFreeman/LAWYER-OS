<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandingAssetService extends BaseService
{
    /**
     * Store the firm logo on the public disk.
     */
    public function storeLogo(UploadedFile $file, int $tenantId): string
    {
        $filename = 'logo_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = "branding/{$tenantId}/{$filename}";
        
        return Storage::disk('public')->putFileAs("branding/{$tenantId}", $file, $filename);
    }

    /**
     * Store the firm stamp on the private (local) disk.
     */
    public function storeStamp(UploadedFile $file, int $tenantId): string
    {
        $filename = 'stamp_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = "branding/{$tenantId}/{$filename}";
        
        return Storage::disk('local')->putFileAs("branding/{$tenantId}", $file, $filename);
    }

    /**
     * Store the firm signature on the private (local) disk.
     */
    public function storeSignature(UploadedFile $file, int $tenantId): string
    {
        $filename = 'signature_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = "branding/{$tenantId}/{$filename}";
        
        return Storage::disk('local')->putFileAs("branding/{$tenantId}", $file, $filename);
    }
}
