<?php

namespace App\Services\Storage;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class StorageResolverService
{
    protected array $diskMap;

    public function __construct()
    {
        $this->diskMap = config('storage.disks', []);
    }

    public function resolve(string $logicalDisk): string
    {
        return $this->diskMap[$logicalDisk] ?? config('filesystems.default');
    }

    public function disk(string $logicalDisk): FilesystemAdapter
    {
        return Storage::disk($this->resolve($logicalDisk));
    }

    /**
     * Return storage provider driver for a resolved disk name (e.g. local, s3)
     */
    public function provider(string $logicalDisk): string
    {
        $disk = $this->resolve($logicalDisk);
        return config("filesystems.disks.{$disk}.driver") ?? 'local';
    }
}
