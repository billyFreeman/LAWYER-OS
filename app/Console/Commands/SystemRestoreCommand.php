<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ZipArchive;

class SystemRestoreCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:restore {timestamp? : The timestamp of the backup (e.g. 2026-05-22_15-30-00), or leave empty for latest}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore the system from a previous backup archive';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            $this->error("Backup directory not found: {$backupDir}");
            return Command::FAILURE;
        }

        $timestamp = $this->argument('timestamp');
        $backupFile = null;

        if ($timestamp) {
            $backupPath = $backupDir . '/backup_' . $timestamp . '.zip';
            if (File::exists($backupPath)) {
                $backupFile = new \SplFileInfo($backupPath);
            }
        } else {
            // Find latest backup
            $files = File::files($backupDir);
            $backupFiles = array_filter($files, function ($file) {
                return str_starts_with($file->getFilename(), 'backup_') && $file->getExtension() === 'zip';
            });

            if (!empty($backupFiles)) {
                usort($backupFiles, function ($a, $b) {
                    return $b->getMTime() - $a->getMTime();
                });
                $backupFile = $backupFiles[0];
            }
        }

        if (!$backupFile) {
            $this->error("No valid backup found to restore.");
            return Command::FAILURE;
        }

        $zipPath = $backupFile->getRealPath();
        $this->info("Restoring from backup: {$zipPath}");

        if (!$this->confirm('WARNING: This will overwrite the current SQLite database and private storage. Are you sure you want to proceed?', false)) {
            $this->info('Restore cancelled.');
            return Command::SUCCESS;
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            $this->error("Failed to open zip file.");
            return Command::FAILURE;
        }

        $extractPath = storage_path('app/backups/temp_extract_' . time());
        File::makeDirectory($extractPath, 0755, true);

        $zip->extractTo($extractPath);
        $zip->close();

        // Restore Database
        $extractedDb = $extractPath . '/database.sqlite';
        if (File::exists($extractedDb)) {
            File::copy($extractedDb, database_path('database.sqlite'));
            $this->info('Database restored successfully.');
        } else {
            $this->warn('No database.sqlite found in backup.');
        }

        // Restore Storage
        $extractedStorage = $extractPath . '/storage_private';
        if (File::exists($extractedStorage) && is_dir($extractedStorage)) {
            $privateStorageDir = storage_path('app/private');
            
            // Optionally clear existing before restore? 
            // For now, we'll just overwrite/merge.
            if (!File::exists($privateStorageDir)) {
                File::makeDirectory($privateStorageDir, 0755, true);
            }

            File::copyDirectory($extractedStorage, $privateStorageDir);
            $this->info('Private storage restored successfully.');
        } else {
            $this->warn('No private storage found in backup.');
        }

        // Cleanup
        File::deleteDirectory($extractPath);

        $this->info('System restore completed.');

        return Command::SUCCESS;
    }
}
