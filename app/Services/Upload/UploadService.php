<?php

namespace App\Services\Upload;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\Monitoring\UploadMonitoringService;
use App\Services\Storage\FilePathService;
use App\Services\Storage\StorageResolverService;
use App\Services\Upload\UploadStorageException;

class UploadService
{
    protected StorageResolverService $resolver;
    protected FilePathService $paths;
    protected UploadSecurityService $security;
    protected UploadMonitoringService $monitoring;

    public function __construct(StorageResolverService $resolver, FilePathService $paths, UploadSecurityService $security, UploadMonitoringService $monitoring)
    {
        $this->resolver = $resolver;
        $this->paths = $paths;
        $this->security = $security;
        $this->monitoring = $monitoring;
    }

    /**
     * Copy a file from an existing storage disk into the logical category for the tenant.
     * Returns the stored relative path.
     */
    public function storeFromDisk(string $sourceDisk, string $sourcePath, string $category, int|string $tenantId, ?string $overrideFilename = null): string
    {
        $diskAdapter = \Illuminate\Support\Facades\Storage::disk($sourceDisk);
        if (! $diskAdapter->exists($sourcePath)) {
            throw new \RuntimeException("Source path does not exist: {$sourceDisk}::{$sourcePath}");
        }

        $content = $diskAdapter->get($sourcePath);
        $extension = pathinfo($sourcePath, PATHINFO_EXTENSION) ?: 'bin';

        if ($overrideFilename !== null) {
            if ($overrideFilename !== basename($overrideFilename) || $this->security->containsUnsafeFilename($overrideFilename)) {
                throw new \RuntimeException('Override filename contains unsafe characters or path traversal.');
            }

            if ($this->security->isBlockedExtension($this->paths->sanitizeExtension($overrideFilename))) {
                throw new \RuntimeException('Override filename extension is not allowed.');
            }
        }

        $filename = $overrideFilename ?? $this->paths->generateFilename($extension);
        $storagePath = $this->paths->generatePath($tenantId, $category, $filename);

        $destDisk = $this->resolver->resolve($category);
        $this->writeToDisk($destDisk, $storagePath, $content, [
            'category' => $category,
            'tenant_id' => $tenantId,
            'source' => 'source_disk',
            'source_disk' => $sourceDisk,
            'source_path' => $sourcePath,
            'size' => strlen($content),
        ]);

        return $storagePath;
    }

    /**
     * Store a file that exists on the local filesystem (absolute path) into logical category.
     */
    public function storeFromLocalPath(string $absolutePath, string $category, int|string $tenantId, ?string $overrideFilename = null): string
    {
        if (! file_exists($absolutePath)) {
            throw new \RuntimeException("Local file does not exist: {$absolutePath}");
        }

        $content = file_get_contents($absolutePath);
        $extension = pathinfo($absolutePath, PATHINFO_EXTENSION) ?: 'bin';

        if ($overrideFilename !== null) {
            if ($overrideFilename !== basename($overrideFilename) || $this->security->containsUnsafeFilename($overrideFilename)) {
                throw new \RuntimeException('Override filename contains unsafe characters or path traversal.');
            }

            if ($this->security->isBlockedExtension($this->paths->sanitizeExtension($overrideFilename))) {
                throw new \RuntimeException('Override filename extension is not allowed.');
            }
        }

        $filename = $overrideFilename ?? $this->paths->generateFilename($extension);
        $storagePath = $this->paths->generatePath($tenantId, $category, $filename);

        $destDisk = $this->resolver->resolve($category);
        $this->writeToDisk($destDisk, $storagePath, $content, [
            'category' => $category,
            'tenant_id' => $tenantId,
            'source' => 'local_path',
            'local_path' => $absolutePath,
            'size' => strlen($content),
        ]);

        return $storagePath;
    }

    /**
     * Ensure a local filesystem path is available for processing (OCR, image libs).
     * If the file is stored on a non-local provider, it will be downloaded to a temp file and returned.
     */
    public function getLocalPathForProcessing(string $storagePath, string $category): string
    {
        $diskName = $this->resolver->resolve($category);
        $provider = $this->resolver->provider($category);

        if ($provider === 'local') {
            return Storage::disk($diskName)->path($storagePath);
        }

        // For non-local providers, download to a temp file
        $content = Storage::disk($diskName)->get($storagePath);
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lawyer_' . Str::uuid()->toString();
        file_put_contents($tmp, $content);
        return $tmp;
    }

    /**
     * Attempt to resolve which configured disk contains the given storage path.
     * Returns disk name or null if not found.
     */
    public function resolveDiskByPath(string $path): ?string
    {
        $disks = array_values(array_unique(array_filter((array) config('storage.disks', []))));
        // include default filesystems disks as well
        $configured = array_keys((array) config('filesystems.disks', []));
        $disks = array_unique(array_merge($disks, $configured));

        foreach ($disks as $d) {
            try {
                if (\Illuminate\Support\Facades\Storage::disk($d)->exists($path)) {
                    return $d;
                }
            } catch (\Throwable $e) {
                // ignore unreachable disks
            }
        }

        return null;
    }

    public function existsOnAny(string $path): bool
    {
        return $this->resolveDiskByPath($path) !== null;
    }

    public function getOnAny(string $path): string
    {
        $disk = $this->resolveDiskByPath($path);
        if (! $disk) {
            throw new \RuntimeException("File not found on any configured disk: {$path}");
        }
        return Storage::disk($disk)->get($path);
    }

    public function mimeTypeOnAny(string $path): ?string
    {
        $disk = $this->resolveDiskByPath($path);
        if (! $disk) return null;
        return Storage::disk($disk)->mimeType($path);
    }

    public function delete(string $path): bool
    {
        $disk = $this->resolveDiskByPath($path);
        if (! $disk) {
            return false;
        }

        return Storage::disk($disk)->delete($path);
    }

    public function getLocalPathForProcessingAny(string $path): string
    {
        $disk = $this->resolveDiskByPath($path) ?? config('filesystems.default');
        $provider = config("filesystems.disks.{$disk}.driver") ?? 'local';

        if ($provider === 'local') {
            return Storage::disk($disk)->path($path);
        }

        $content = Storage::disk($disk)->get($path);
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lawyer_' . Str::uuid()->toString();
        file_put_contents($tmp, $content);
        return $tmp;
    }

    /**
     * Store an UploadedFile into logical category for the tenant.
     * Returns the stored relative path.
     */
    public function storeUploadedFile(UploadedFile $file, string $category, int|string $tenantId): string
    {
        $this->monitoring->recordAttempt([
            'category' => $category,
            'tenant_id' => $tenantId,
            'client_name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime' => $file->getClientMimeType(),
        ]);

        if (! $this->security->validateUploadedFile($file)) {
            $this->monitoring->recordFailure([
                'category' => $category,
                'tenant_id' => $tenantId,
                'reason' => 'security_validation_failed',
            ]);
            throw new \RuntimeException('Upload failed security validation');
        }

        $extension = $file->getClientOriginalExtension() ?: $file->getClientMimeType();
        $filename = $this->paths->generateFilename($extension);
        $storagePath = $this->paths->generatePath($tenantId, $category, $filename);
        $directory = dirname($storagePath);

        $disk = $this->resolver->resolve($category);
        $stream = fopen($file->getRealPath(), 'rb');

        if ($stream === false) {
            throw new \RuntimeException('Unable to open uploaded file for storage.');
        }

        try {
            $this->writeToDisk($disk, $storagePath, $stream, [
                'category' => $category,
                'tenant_id' => $tenantId,
                'source' => 'uploaded_file',
                'client_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getClientMimeType() ?: $file->getMimeType(),
            ]);
        } finally {
            fclose($stream);
        }

        return $storagePath;
    }

    /**
     * Store raw content (string) into logical category with given extension.
     */
    public function storeRaw(string $content, string $category, string $extension, int|string $tenantId): string
    {
        $extension = $this->paths->sanitizeExtension($extension);
        if ($this->security->isBlockedExtension($extension)) {
            throw new \RuntimeException('Raw upload failed security validation: disallowed extension');
        }

        $mime = 'application/octet-stream';
        if (extension_loaded('fileinfo')) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $detected = $finfo->buffer($content);
            if (!empty($detected)) {
                $mime = $detected;
            }
        }
        if (! $this->security->validateRawContent($mime, strlen($content), $extension)) {
            throw new \RuntimeException('Raw upload failed security validation');
        }

        $filename = $this->paths->generateFilename($extension);
        $storagePath = $this->paths->generatePath($tenantId, $category, $filename);

        $disk = $this->resolver->resolve($category);
        $this->writeToDisk($disk, $storagePath, $content, [
            'category' => $category,
            'tenant_id' => $tenantId,
            'extension' => $extension,
            'mime' => $mime,
            'size' => strlen($content),
        ]);

        return $storagePath;
    }

    protected function writeToDisk(string $disk, string $path, mixed $content, array $context = []): void
    {
        if (! is_string($content) && ! is_resource($content)) {
            throw new \InvalidArgumentException('UploadService writeToDisk expects string or resource content.');
        }

        $context = array_merge([
            'disk' => $disk,
            'path' => $path,
        ], $context);

        if (is_string($content)) {
            $context['size'] = $context['size'] ?? strlen($content);
        }

        $this->monitoring->recordAttempt(array_merge($context, ['action' => 'write_to_disk']));

        try {
            $result = Storage::disk($disk)->put($path, $content);
            if ($result === false) {
                throw UploadStorageException::fromError('Storage write returned false', $disk, $path, $context);
            }

            Log::info('UploadService wrote content to disk', $context);
            $this->monitoring->recordSuccess(array_merge($context, ['action' => 'write_to_disk']));
        } catch (\Throwable $exception) {
            $context = array_merge($context, [
                'exception_message' => $exception->getMessage(),
            ]);
            Log::error('UploadService failed to write content to disk', $context);
            $this->monitoring->recordFailure(array_merge($context, ['action' => 'write_to_disk']));
            throw UploadStorageException::fromError('UploadService failed to write content to disk: ' . $exception->getMessage(), $disk, $path, $context);
        }
    }
}
