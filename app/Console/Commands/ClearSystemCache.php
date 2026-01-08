<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearSystemCache extends Command
{
    protected $signature = 'system:clear-cache';
    protected $description = 'Clear all system caches safely';

    public function handle()
    {
        $this->info('Clearing system caches...');
        
        // Clear application cache
        cache()->flush();
        $this->info('✓ Application cache cleared');
        
        // Clear config cache
        $this->call('config:clear');
        $this->info('✓ Config cache cleared');
        
        // Clear route cache
        $this->call('route:clear');
        $this->info('✓ Route cache cleared');
        
        // Clear view cache
        $this->call('view:clear');
        $this->info('✓ View cache cleared');
        
        $this->info('All caches cleared successfully!');
        
        return 0;
    }
}