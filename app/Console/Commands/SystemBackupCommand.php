<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Carbon\Carbon;

class SystemBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup the SQLite database and private storage';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting system backup...');

        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $zipPath = $backupDir . '/backup_' . $timestamp . '.zip';

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->error("Failed to create zip file: {$zipPath}");
            return Command::FAILURE;
        }

        // Backup SQLite DB
        $dbPath = database_path('database.sqlite');
        if (File::exists($dbPath)) {
            $zip->addFile($dbPath, 'database.sqlite');
            $this->info('Added database.sqlite to backup.');
        } else {
            $this->warn('database.sqlite not found. Skipping.');
        }

        // Backup private storage
        $privateStorageDir = storage_path('app/private');
        if (File::exists($privateStorageDir)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($privateStorageDir),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = 'storage_private/' . substr($filePath, strlen($privateStorageDir) + 1);
                    $zip->addFile($filePath, $relativePath);
                }
            }
            $this->info('Added private storage files to backup.');
        } else {
            $this->warn('Private storage directory not found. Skipping.');
        }

        $zip->close();

        $this->info("Backup created successfully: {$zipPath}");

        $this->enforceRetentionPolicy($backupDir);

        return Command::SUCCESS;
    }

    private function enforceRetentionPolicy(string $backupDir)
    {
        $maxBackups = 10;
        $files = File::files($backupDir);
        
        // Filter only backup zip files
        $backupFiles = array_filter($files, function ($file) {
            return str_starts_with($file->getFilename(), 'backup_') && $file->getExtension() === 'zip';
        });

        // Sort by modified time descending (newest first)
        usort($backupFiles, function ($a, $b) {
            return $b->getMTime() - $a->getMTime();
        });

        if (count($backupFiles) > $maxBackups) {
            $filesToDelete = array_slice($backupFiles, $maxBackups);
            foreach ($filesToDelete as $file) {
                File::delete($file->getRealPath());
                $this->info("Deleted old backup: " . $file->getFilename());
            }
        }
    }
}
