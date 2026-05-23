<?php

namespace App\Services;

use Illuminate\Support\Facades\URL;
use App\Models\Document;
use App\Services\Storage\StorageResolverService;

class DocumentUrlService
{
    protected StorageResolverService $storageResolver;

    public function __construct(StorageResolverService $storageResolver)
    {
        $this->storageResolver = $storageResolver;
    }

    /**
     * Return an access URL for a document. For now, use local signed route.
     */
    public function accessUrl(Document $document, int $minutes = 15): string
    {
        // For now, local temporary signed route to download controller
        return URL::temporarySignedRoute(
            'documents.download.signed',
            now()->addMinutes($minutes),
            ['locale' => app()->getLocale() ?: 'en', 'document' => $document->id]
        );
    }

    /**
     * Placeholder for provider-specific URLs in future (S3, CDN).
     */
    public function providerUrl(Document $document): string
    {
        $logical = 'documents';
        $disk = $document->storage_disk ?? $document->disk ?? $this->storageResolver->resolve($logical);

        try {
            return $this->storageResolver->disk($logical)->url($document->storage_path ?? $document->file_path);
        } catch (\Throwable $e) {
            // Fallback to local signed route
            return $this->accessUrl($document, 15);
        }
    }
}
