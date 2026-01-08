<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BackupSystem extends Command
{
    protected $signature = 'system:backup {--type=full : Backup type (full, data-only, structure-only)}';
    protected $description = 'Create system backup including database and important files';

    public function handle()
    {
        $this->info('🔄 Starting system backup...');
        
        $backupType = $this->option('type');
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $backupDir = "backups/{$timestamp}";
        
        // Create backup directory
        if (!Storage::disk('local')->exists($backupDir)) {
            Storage::disk('local')->makeDirectory($backupDir);
        }

        try {
            // 1. Database backup
            $this->info('📊 Backing up database...');
            $this->backupDatabase($backupDir, $backupType);

            // 2. Configuration files backup
            if ($backupType === 'full') {
                $this->info('⚙️  Backing up configuration files...');
                $this->backupConfigFiles($backupDir);

                // 3. Important application files
                $this->info('📁 Backing up application files...');
                $this->backupAppFiles($backupDir);
            }

            // 4. Create backup info file
            $this->createBackupInfo($backupDir, $backupType);

            // 5. Cleanup old backups (keep last 10)
            $this->cleanupOldBackups();

            $this->info('✅ Backup completed successfully!');
            $this->info("📦 Backup location: storage/app/{$backupDir}");
            
            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Backup failed: ' . $e->getMessage());
            return 1;
        }
    }

    private function backupDatabase($backupDir, $type)
    {
        $dbConfig = config('database.connections.' . config('database.default'));
        $dbName = $dbConfig['database'];
        $dbUser = $dbConfig['username'];
        $dbPassword = $dbConfig['password'];
        $dbHost = $dbConfig['host'];
        $dbPort = $dbConfig['port'];

        $backupFile = storage_path("app/{$backupDir}/database_backup.sql");

        // Build mysqldump command
        $command = "mysqldump";
        $command .= " --host={$dbHost}";
        $command .= " --port={$dbPort}";
        $command .= " --user={$dbUser}";
        
        if ($dbPassword) {
            $command .= " --password={$dbPassword}";
        }

        // Add options based on backup type
        switch ($type) {
            case 'structure-only':
                $command .= " --no-data";
                break;
            case 'data-only':
                $command .= " --no-create-info";
                break;
            default: // full
                $command .= " --routines --triggers";
                break;
        }

        $command .= " {$dbName} > {$backupFile}";

        // Execute backup command
        $result = null;
        $output = [];
        exec($command, $output, $result);

        if ($result !== 0) {
            throw new \Exception("Database backup failed with exit code: {$result}");
        }

        // Compress the SQL file
        if (file_exists($backupFile)) {
            $compressedFile = $backupFile . '.gz';
            exec("gzip {$backupFile}", $output, $result);
            
            if ($result === 0 && file_exists($compressedFile)) {
                $this->info('✅ Database backup compressed successfully');
            }
        }
    }

    private function backupConfigFiles($backupDir)
    {
        $configFiles = [
            '.env',
            'config/app.php',
            'config/database.php',
            'config/auth.php',
            'composer.json',
            'composer.lock',
            'package.json'
        ];

        $configBackupDir = "{$backupDir}/config";
        Storage::disk('local')->makeDirectory($configBackupDir);

        foreach ($configFiles as $file) {
            if (file_exists(base_path($file))) {
                $content = file_get_contents(base_path($file));
                Storage::disk('local')->put("{$configBackupDir}/" . basename($file), $content);
            }
        }
    }

    private function backupAppFiles($backupDir)
    {
        $appDirs = [
            'app/Models',
            'app/Http/Controllers',
            'app/Console/Commands',
            'database/migrations',
            'database/seeders',
            'routes'
        ];

        foreach ($appDirs as $dir) {
            if (is_dir(base_path($dir))) {
                $this->copyDirectory(base_path($dir), storage_path("app/{$backupDir}/app/" . basename($dir)));
            }
        }
    }

    private function copyDirectory($source, $destination)
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $target = $destination . DIRECTORY_SEPARATOR . $iterator->getSubPathName();
            
            if ($item->isDir()) {
                if (!is_dir($target)) {
                    mkdir($target, 0755, true);
                }
            } else {
                copy($item, $target);
            }
        }
    }

    private function createBackupInfo($backupDir, $type)
    {
        $info = [
            'backup_date' => Carbon::now()->toISOString(),
            'backup_type' => $type,
            'laravel_version' => app()->version(),
            'php_version' => PHP_VERSION,
            'database_name' => config('database.connections.' . config('database.default') . '.database'),
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'tables_count' => \DB::select("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = ?", [config('database.connections.' . config('database.default') . '.database')])[0]->count ?? 0
        ];

        Storage::disk('local')->put("{$backupDir}/backup_info.json", json_encode($info, JSON_PRETTY_PRINT));
    }

    private function cleanupOldBackups()
    {
        $backupDirs = collect(Storage::disk('local')->directories('backups'))
            ->sortByDesc(function ($dir) {
                return Storage::disk('local')->lastModified($dir);
            });

        if ($backupDirs->count() > 10) {
            $toDelete = $backupDirs->skip(10);
            
            foreach ($toDelete as $dir) {
                Storage::disk('local')->deleteDirectory($dir);
                $this->info("🗑️  Deleted old backup: {$dir}");
            }
        }
    }
}