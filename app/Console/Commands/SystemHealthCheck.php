<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Transaksi;
use App\Models\Kas;

class SystemHealthCheck extends Command
{
    protected $signature = 'system:health-check';
    protected $description = 'Perform comprehensive system health check';

    public function handle()
    {
        $this->info('🔍 Starting System Health Check...');
        $this->newLine();

        $issues = [];
        $warnings = [];

        // Check 1: Menu without ingredients
        $menusWithoutIngredients = Menu::doesntHave('bahans')->count();
        if ($menusWithoutIngredients > 0) {
            $issues[] = "❌ {$menusWithoutIngredients} menu(s) have no ingredients defined";
        } else {
            $this->info('✅ All menus have ingredients defined');
        }

        // Check 2: Ingredients with zero or negative stock
        $negativeStockBahans = Bahan::where('stok', '<', 0)->count();
        $zeroStockBahans = Bahan::where('stok', '=', 0)->count();
        
        if ($negativeStockBahans > 0) {
            $issues[] = "❌ {$negativeStockBahans} ingredient(s) have negative stock";
        }
        
        if ($zeroStockBahans > 0) {
            $warnings[] = "⚠️  {$zeroStockBahans} ingredient(s) are out of stock";
        }

        // Check 3: Low stock ingredients
        $lowStockBahans = Bahan::whereRaw('stok <= stok_minimum')->count();
        if ($lowStockBahans > 0) {
            $warnings[] = "⚠️  {$lowStockBahans} ingredient(s) have low stock";
        }

        // Check 4: Orphaned transactions
        $orphanedTransactions = Transaksi::doesntHave('details')
            ->where('status_pembayaran', 'belum_bayar')
            ->where('created_at', '<', now()->subHours(2))
            ->count();
        
        if ($orphanedTransactions > 0) {
            $warnings[] = "⚠️  {$orphanedTransactions} orphaned transaction(s) found";
        }

        // Check 5: Menu status consistency
        $this->info('🔄 Checking menu status consistency...');
        $menus = Menu::with('bahans')->get();
        $statusUpdated = 0;
        
        foreach ($menus as $menu) {
            $currentStatus = $menu->status;
            $calculatedStatus = $menu->getStatus();
            
            if ($currentStatus !== $calculatedStatus) {
                $menu->update(['status' => $calculatedStatus]);
                $statusUpdated++;
            }
        }
        
        if ($statusUpdated > 0) {
            $this->info("✅ Updated status for {$statusUpdated} menu(s)");
        } else {
            $this->info('✅ All menu statuses are consistent');
        }

        // Check 6: Kas balance consistency
        $kas = Kas::first();
        if ($kas) {
            $calculatedSaldo = $kas->getCalculatedSaldo();
            $currentSaldo = $kas->saldo;
            $difference = abs($calculatedSaldo - $currentSaldo);
            
            if ($difference > 1000) { // Allow small rounding differences
                $warnings[] = "⚠️  Kas balance inconsistency detected (Difference: Rp " . number_format($difference, 0, ',', '.') . ")";
                
                if ($this->confirm('Do you want to sync the kas balance?')) {
                    $kas->syncSaldo();
                    $this->info('✅ Kas balance synchronized');
                }
            } else {
                $this->info('✅ Kas balance is consistent');
            }
        }

        // Check 7: Database integrity
        $this->info('🔄 Checking database integrity...');
        
        // Check foreign key constraints
        $invalidMenuBahan = \DB::table('menu_bahan')
            ->leftJoin('menus', 'menu_bahan.id_menu', '=', 'menus.id_menu')
            ->leftJoin('bahans', 'menu_bahan.id_bahan', '=', 'bahans.id_bahan')
            ->whereNull('menus.id_menu')
            ->orWhereNull('bahans.id_bahan')
            ->count();
        
        if ($invalidMenuBahan > 0) {
            $issues[] = "❌ {$invalidMenuBahan} invalid menu-bahan relationship(s) found";
        } else {
            $this->info('✅ Menu-bahan relationships are valid');
        }

        // Summary
        $this->newLine();
        $this->info('📊 HEALTH CHECK SUMMARY');
        $this->info('========================');
        
        if (empty($issues) && empty($warnings)) {
            $this->info('🎉 System is healthy! No issues found.');
        } else {
            if (!empty($issues)) {
                $this->error('CRITICAL ISSUES:');
                foreach ($issues as $issue) {
                    $this->error($issue);
                }
                $this->newLine();
            }
            
            if (!empty($warnings)) {
                $this->warn('WARNINGS:');
                foreach ($warnings as $warning) {
                    $this->warn($warning);
                }
            }
        }

        // Performance metrics
        $this->newLine();
        $this->info('📈 PERFORMANCE METRICS');
        $this->info('======================');
        $this->info('Total Menus: ' . Menu::count());
        $this->info('Total Ingredients: ' . Bahan::count());
        $this->info('Total Transactions: ' . Transaksi::count());
        $this->info('Available Menus: ' . Menu::where('status', 'tersedia')->count());
        $this->info('Limited Menus: ' . Menu::where('status', 'terbatas')->count());
        $this->info('Unavailable Menus: ' . Menu::where('status', 'tidak_tersedia')->count());

        return empty($issues) ? 0 : 1;
    }
}