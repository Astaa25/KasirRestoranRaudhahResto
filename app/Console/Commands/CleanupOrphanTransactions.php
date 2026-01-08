<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaksi;

class CleanupOrphanTransactions extends Command
{
    protected $signature = 'kasir:cleanup-orphan';
    protected $description = 'Cleanup orphan transactions (transactions without details)';

    public function handle()
    {
        $this->info('Starting cleanup of orphan transactions...');
        
        // Find orphan transactions
        $orphanTransactions = Transaksi::whereDoesntHave('details')
            ->where(function($query) {
                $query->where('status_pembayaran', 'belum_bayar')
                      ->orWhereNull('status_pembayaran');
            })
            ->get();
        
        $count = $orphanTransactions->count();
        
        if ($count == 0) {
            $this->info('No orphan transactions found.');
            return;
        }
        
        $this->info("Found {$count} orphan transactions:");
        
        // Show details
        foreach ($orphanTransactions as $transaction) {
            $this->line("- ID: {$transaction->id_transaksi}, Meja: {$transaction->nomor_meja}, Status: " . 
                      ($transaction->status_pembayaran ?? 'NULL') . 
                      ", Tanggal: {$transaction->tanggal_transaksi}");
        }
        
        if ($this->confirm('Do you want to delete these orphan transactions?')) {
            foreach ($orphanTransactions as $transaction) {
                $transaction->delete();
            }
            
            $this->info("Successfully deleted {$count} orphan transactions.");
        } else {
            $this->info('Cleanup cancelled.');
        }
    }
}