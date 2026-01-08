<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ShowActiveSessions extends Command
{
    protected $signature = 'sessions:show';
    protected $description = 'Show active user sessions per device';

    public function handle()
    {
        $this->info('Active Sessions per Device:');
        $this->info('================================');
        
        // Get all cache keys that match our pattern
        $cacheKeys = [];
        
        // This is a simplified approach - in production you might want to use Redis SCAN
        // or store session keys in a separate index
        
        $this->info('Note: This command shows a simplified view.');
        $this->info('For detailed session monitoring, check the application logs.');
        
        // Show some sample data structure
        $this->info('');
        $this->info('Session Data Structure:');
        $this->info('- device_active_session_{fingerprint} => session data');
        $this->info('- session_device_{session_id} => device data');
        
        $this->info('');
        $this->info('How it works:');
        $this->info('1. Each device can only have 1 active user session');
        $this->info('2. Same user can login on multiple devices');
        $this->info('3. If different user logs in on same device, previous user is logged out');
        
        return 0;
    }
}