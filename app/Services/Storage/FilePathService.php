<?php

namespace App\Services\Storage;

class FilePathService
{
    /**
     * Normalize a path into forward-slash format with no duplicate separators.
     */
    public function normalize(string $path): string
    {
        $path = trim(str_replace('\\', '/', $path), '/');
        return preg_replace('#/+#', '/', $path);
    }

    /**
     * Generate tenant base directory.
     */
    public function tenantDirectory(int|string $tenantId): string
    {
        return $this->normalize("tenants/{$tenantId}");
    }

    /**
     * Generate standardized path for category with year/month and uuid filename.
     * Example: tenants/{tenant_id}/{category}/{YYYY}/{MM}/{uuid}.{ext}
     */
    public function generatePath(int|string $tenantId, string $category, string $filename): string
    {
        $year = date('Y');
        $month = date('m');
        $filename = $this->normalize($filename);
        return $this->normalize("tenants/{$tenantId}/{$category}/{$year}/{$month}/{$filename}");
    }

    /**
     * Generate a safe UUID-based filename with sanitized extension.
     */
    public function generateFilename(?string $extension): string
    {
        $ext = $this->sanitizeExtension($extension);
        $uuid = (string) \Illuminate\Support\Str::uuid();
        return $ext ? "{$uuid}.{$ext}" : $uuid;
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
}
