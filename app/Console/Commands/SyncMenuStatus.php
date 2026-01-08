<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Menu;
use App\Models\Bahan;

class SyncMenuStatus extends Command
{
    protected $signature = 'menu:sync-status {--force : Force update all menu statuses}';
    protected $description = 'Synchronize menu status based on ingredient availability';

    public function handle()
    {
        $this->info('🔄 Synchronizing menu statuses...');
        
        $menus = Menu::with('bahans')->get();
        $updated = 0;
        $errors = 0;

        $progressBar = $this->output->createProgressBar($menus->count());
        $progressBar->start();

        foreach ($menus as $menu) {
            try {
                $currentStatus = $menu->status;
                $calculatedStatus = $menu->getStatus();
                
                if ($this->option('force') || $currentStatus !== $calculatedStatus) {
                    $menu->update(['status' => $calculatedStatus]);
                    $updated++;
                    
                    $this->newLine();
                    $this->info("Updated {$menu->nama_menu}: {$currentStatus} → {$calculatedStatus}");
                }
            } catch (\Exception $e) {
                $errors++;
                $this->newLine();
                $this->error("Error updating {$menu->nama_menu}: " . $e->getMessage());
            }
            
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Summary
        $this->info('📊 SYNC SUMMARY');
        $this->info('===============');
        $this->info("Total menus processed: {$menus->count()}");
        $this->info("Menus updated: {$updated}");
        
        if ($errors > 0) {
            $this->error("Errors encountered: {$errors}");
        }

        // Current status distribution
        $statusCounts = Menu::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $this->newLine();
        $this->info('📈 CURRENT STATUS DISTRIBUTION');
        $this->info('==============================');
        
        foreach ($statusCounts as $status => $count) {
            $statusText = match($status) {
                'tersedia' => '✅ Available',
                'terbatas' => '⚠️  Limited',
                'tidak_tersedia' => '❌ Unavailable',
                default => "❓ {$status}"
            };
            $this->info("{$statusText}: {$count}");
        }

        return $errors > 0 ? 1 : 0;
    }
}