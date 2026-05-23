<?php

namespace App\Services\Upload;

use Illuminate\Http\UploadedFile;

class UploadSecurityService
{
    public function validateUploadedFile(UploadedFile $file): bool
    {
        $originalName = $file->getClientOriginalName();
        if ($this->containsUnsafeFilename($originalName)) {
            return false;
        }

        $extension = $this->extractExtension($originalName);
        if ($this->isBlockedExtension($extension)) {
            return false;
        }

        $mime = $file->getClientMimeType() ?: $file->getMimeType();
        if (!$this->isAllowedMime($mime)) {
            return false;
        }

        $maxKb = $this->maxSizeKb();
        if ($file->getSize() / 1024 > $maxKb) {
            return false;
        }

        return true;
    }

    public function validateRawContent(string $mime, int $sizeBytes, ?string $extension = null): bool
    {
        if ($extension && $this->isBlockedExtension($extension)) {
            return false;
        }

        if (!$this->isAllowedMime($mime)) {
            return false;
        }

        $maxKb = $this->maxSizeKb();
        if ($sizeBytes / 1024 > $maxKb) {
            return false;
        }

        return true;
    }

    public function containsUnsafeFilename(string $filename): bool
    {
        if (strpos($filename, "\0") !== false) {
            return true;
        }

        if (preg_match('#(^|[\\/])\.\.([\\/]|$)#', $filename)) {
            return true;
        }

        if (preg_match('#[\\/:*?"<>|]#', $filename)) {
            return true;
        }

        return false;
    }

    public function isBlockedExtension(?string $extension): bool
    {
        $extension = $this->sanitizeExtension($extension);
        return !empty($extension) && in_array($extension, $this->blockedExtensions(), true);
    }

    public function sanitizeExtension(?string $extension): string
    {
        if (empty($extension)) {
            return '';
        }

        $ext = strtolower($extension);
        $ext = preg_replace('/[^a-z0-9]+/', '', $ext);
        return $ext ?: '';
    }

    protected function isAllowedMime(string $mime): bool
    {
        $forbidden = $this->forbiddenMimePatterns();
        foreach ($forbidden as $pattern) {
            if (stripos($mime, $pattern) !== false) {
                return false;
            }
        }

        $allowed = $this->allowedMimes();
        if (!empty($allowed) && !in_array($mime, $allowed, true)) {
            return false;
        }

        return true;
    }

    protected function allowedMimes(): array
    {
        return config('upload-security.allowed_mimes', config('upload.allowed_mimes', []));
    }

    public function allowedExtensions(): array
    {
        return config('upload-security.allowed_extensions', []);
    }

    protected function blockedExtensions(): array
    {
        return config('upload-security.blocked_extensions', []);
    }

    protected function forbiddenMimePatterns(): array
    {
        return config('upload-security.forbidden_mime_patterns', config('upload.forbidden_mime_patterns', []));
    }

    protected function maxSizeKb(): int
    {
        return (int) config('upload-security.max_size_kb', config('upload.max_size_kb', 51200));
    }

    protected function extractExtension(string $filename): string
    {
        return $this->sanitizeExtension(pathinfo($filename, PATHINFO_EXTENSION));
    }
}
