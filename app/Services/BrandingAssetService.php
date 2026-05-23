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
        $upload = app(\App\Services\Upload\UploadService::class);
        return $upload->storeUploadedFile($file, 'branding', $tenantId);
    }

    /**
     * Store the firm stamp on the private (local) disk.
     */
    public function storeStamp(UploadedFile $file, int $tenantId): string
    {
        $upload = app(\App\Services\Upload\UploadService::class);
        return $upload->storeUploadedFile($file, 'branding', $tenantId);
    }

    /**
     * Store the firm signature on the private (local) disk.
     */
    public function storeSignature(UploadedFile $file, int $tenantId): string
    {
        $upload = app(\App\Services\Upload\UploadService::class);
        return $upload->storeUploadedFile($file, 'branding', $tenantId);
    }
}
