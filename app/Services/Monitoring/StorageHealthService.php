<?php

namespace App\Services\Monitoring;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class StorageHealthService
{
    public function getDiskReport(): array
    {
        $disks = config('storage.disks', []);
        $report = [];

        foreach ($disks as $logical => $diskName) {
            $report[$logical] = $this->checkDisk($diskName);
        }

        return $report;
    }

    public function checkDisk(string $diskName): array
    {
        $driver = config("filesystems.disks.{$diskName}.driver") ?? 'local';
        $status = [
            'disk' => $diskName,
            'driver' => $driver,
            'writable' => false,
            'root' => null,
            'errors' => [],
        ];

        try {
            if ($driver === 'local') {
                $root = Storage::disk($diskName)->path('');
                $status['root'] = $root;
                $status['writable'] = is_writable($root);
            } else {
                $status['root'] = config("filesystems.disks.{$diskName}.root") ?? null;
                $status['writable'] = true;
            }
        } catch (\Throwable $e) {
            $status['errors'][] = $e->getMessage();
        }

        return $status;
    }

    public function evaluateSignedUrl(string $url): array
    {
        try {
            $parsed = parse_url($url);
            parse_str($parsed['query'] ?? '', $query);

            return [
                'valid_structure' => isset($query['expires']) && isset($query['signature']),
                'expires_at' => $query['expires'] ?? null,
            ];
        } catch (\Throwable $e) {
            return ['valid_structure' => false, 'error' => $e->getMessage()];
        }
    }

    public function getQueueLatencyReport(string $queue = null): array
    {
        return [
            'queue' => $queue ?? 'default',
            'message' => 'latency metrics are not implemented yet; placeholder only',
        ];
    }
}
