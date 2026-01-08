<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Menu;

class CleanupExpiredStock
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Cleanup expired stock reservations
        $this->cleanupExpiredStockReservations();
        
        return $next($request);
    }
    
    /**
     * Cleanup expired stock reservations from session
     */
    private function cleanupExpiredStockReservations()
    {
        $sessionKeys = array_keys(session()->all());
        
        foreach ($sessionKeys as $key) {
            // Check for timeout keys
            if (strpos($key, 'temp_stock_timeout_meja_') === 0) {
                $timeout = session($key);
                
                if ($timeout && now()->gt($timeout)) {
                    // Extract meja number
                    $meja = str_replace('temp_stock_timeout_meja_', '', $key);
                    $stockKey = "temp_stock_reduction_meja_{$meja}";
                    
                    // Restore stock
                    $tempReductions = session($stockKey, []);
                    
                    foreach ($tempReductions as $menuId => $quantity) {
                        $menu = Menu::with('bahans')->find($menuId);
                        if ($menu) {
                            foreach ($menu->bahans as $bahan) {
                                $toAdd = $bahan->pivot->jumlah_dibutuhkan * $quantity;
                                $bahan->increment('stok', $toAdd);
                            }
                        }
                    }
                    
                    // Clear session
                    session()->forget($stockKey);
                    session()->forget($key);
                    
                    \Log::info("Auto-cleanup: Restored stock for expired session meja {$meja}");
                }
            }
        }
    }
}