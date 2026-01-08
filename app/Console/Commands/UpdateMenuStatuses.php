<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Menu;

class UpdateMenuStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'menu:update-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update all menu statuses based on current bahan stock availability';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating menu statuses...');
        
        $menus = Menu::with('bahans')->get();
        $updated = 0;
        
        foreach ($menus as $menu) {
            $oldStatus = $menu->status;
            $menu->updateStatus();
            
            if ($oldStatus !== $menu->status) {
                $updated++;
                $this->line("Updated {$menu->nama_menu}: {$oldStatus} -> {$menu->status}");
            }
        }
        
        $this->info("Updated {$updated} menu statuses out of {$menus->count()} total menus.");
        
        return 0;
    }
}
