<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Transaksi;

class SystemController extends Controller
{
    /**
     * System health check endpoint
     */
    public function healthCheck()
    {
        $checks = [];
        $overallStatus = 'healthy';

        // Database connectivity check
        try {
            DB::connection()->getPdo();
            $checks['database'] = [
                'status' => 'healthy',
                'message' => 'Database connection successful',
                'response_time' => $this->measureExecutionTime(function() {
                    return DB::select('SELECT 1');
                })
            ];
        } catch (\Exception $e) {
            $checks['database'] = [
                'status' => 'unhealthy',
                'message' => 'Database connection failed: ' . $e->getMessage(),
                'response_time' => null
            ];
            $overallStatus = 'unhealthy';
        }

        // Cache system check
        try {
            $testKey = 'health_check_' . time();
            Cache::put($testKey, 'test', 10);
            $retrieved = Cache::get($testKey);
            Cache::forget($testKey);
            
            $checks['cache'] = [
                'status' => $retrieved === 'test' ? 'healthy' : 'unhealthy',
                'message' => $retrieved === 'test' ? 'Cache system working' : 'Cache system not working',
                'driver' => config('cache.default')
            ];
        } catch (\Exception $e) {
            $checks['cache'] = [
                'status' => 'unhealthy',
                'message' => 'Cache system error: ' . $e->getMessage(),
                'driver' => config('cache.default')
            ];
            $overallStatus = 'degraded';
        }

        // File system check
        try {
            $testFile = storage_path('logs/health_check_test.txt');
            file_put_contents($testFile, 'test');
            $content = file_get_contents($testFile);
            unlink($testFile);
            
            $checks['filesystem'] = [
                'status' => $content === 'test' ? 'healthy' : 'unhealthy',
                'message' => $content === 'test' ? 'File system writable' : 'File system not writable',
                'storage_path' => storage_path()
            ];
        } catch (\Exception $e) {
            $checks['filesystem'] = [
                'status' => 'unhealthy',
                'message' => 'File system error: ' . $e->getMessage(),
                'storage_path' => storage_path()
            ];
            $overallStatus = 'degraded';
        }

        // Application-specific checks
        $checks['menu_system'] = $this->checkMenuSystem();
        $checks['stock_system'] = $this->checkStockSystem();
        $checks['transaction_system'] = $this->checkTransactionSystem();

        // Check if any app-specific system is unhealthy
        foreach (['menu_system', 'stock_system', 'transaction_system'] as $system) {
            if ($checks[$system]['status'] === 'unhealthy') {
                $overallStatus = 'degraded';
            }
        }

        return response()->json([
            'status' => $overallStatus,
            'timestamp' => now()->toISOString(),
            'checks' => $checks,
            'system_info' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'environment' => app()->environment(),
                'debug_mode' => config('app.debug'),
                'timezone' => config('app.timezone')
            ]
        ], $overallStatus === 'healthy' ? 200 : 503);
    }

    private function checkMenuSystem()
    {
        try {
            $menuCount = Menu::count();
            $menusWithIngredients = Menu::has('bahans')->count();
            $availableMenus = Menu::where('status', 'tersedia')->count();
            
            $status = 'healthy';
            $issues = [];
            
            if ($menuCount === 0) {
                $status = 'unhealthy';
                $issues[] = 'No menus found in system';
            }
            
            if ($menusWithIngredients < $menuCount) {
                $status = 'degraded';
                $issues[] = ($menuCount - $menusWithIngredients) . ' menus without ingredients';
            }
            
            return [
                'status' => $status,
                'message' => empty($issues) ? 'Menu system operational' : implode(', ', $issues),
                'metrics' => [
                    'total_menus' => $menuCount,
                    'menus_with_ingredients' => $menusWithIngredients,
                    'available_menus' => $availableMenus
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'message' => 'Menu system error: ' . $e->getMessage(),
                'metrics' => null
            ];
        }
    }

    private function checkStockSystem()
    {
        try {
            $totalBahans = Bahan::count();
            $outOfStock = Bahan::where('stok', '<=', 0)->count();
            $lowStock = Bahan::whereRaw('stok > 0 AND stok <= stok_minimum')->count();
            
            $status = 'healthy';
            $issues = [];
            
            if ($outOfStock > 0) {
                $status = 'degraded';
                $issues[] = $outOfStock . ' ingredients out of stock';
            }
            
            if ($lowStock > 0) {
                if ($status !== 'degraded') $status = 'warning';
                $issues[] = $lowStock . ' ingredients low on stock';
            }
            
            return [
                'status' => $status,
                'message' => empty($issues) ? 'Stock system operational' : implode(', ', $issues),
                'metrics' => [
                    'total_ingredients' => $totalBahans,
                    'out_of_stock' => $outOfStock,
                    'low_stock' => $lowStock
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'message' => 'Stock system error: ' . $e->getMessage(),
                'metrics' => null
            ];
        }
    }

    private function checkTransactionSystem()
    {
        try {
            $todayTransactions = Transaksi::whereDate('tanggal_transaksi', today())->count();
            $pendingTransactions = Transaksi::where('status_pembayaran', 'belum_bayar')->count();
            $orphanedTransactions = Transaksi::doesntHave('details')
                ->where('status_pembayaran', 'belum_bayar')
                ->where('created_at', '<', now()->subHours(2))
                ->count();
            
            $status = 'healthy';
            $issues = [];
            
            if ($orphanedTransactions > 0) {
                $status = 'degraded';
                $issues[] = $orphanedTransactions . ' orphaned transactions found';
            }
            
            if ($pendingTransactions > 10) {
                if ($status !== 'degraded') $status = 'warning';
                $issues[] = $pendingTransactions . ' pending transactions';
            }
            
            return [
                'status' => $status,
                'message' => empty($issues) ? 'Transaction system operational' : implode(', ', $issues),
                'metrics' => [
                    'today_transactions' => $todayTransactions,
                    'pending_transactions' => $pendingTransactions,
                    'orphaned_transactions' => $orphanedTransactions
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'message' => 'Transaction system error: ' . $e->getMessage(),
                'metrics' => null
            ];
        }
    }

    private function measureExecutionTime($callback)
    {
        $start = microtime(true);
        $callback();
        $end = microtime(true);
        
        return round(($end - $start) * 1000, 2) . 'ms';
    }

    /**
     * System metrics endpoint
     */
    public function metrics()
    {
        return response()->json([
            'timestamp' => now()->toISOString(),
            'metrics' => [
                'database' => [
                    'total_tables' => $this->getTableCount(),
                    'total_records' => $this->getTotalRecords(),
                    'database_size' => $this->getDatabaseSize()
                ],
                'application' => [
                    'total_menus' => Menu::count(),
                    'total_ingredients' => Bahan::count(),
                    'total_transactions' => Transaksi::count(),
                    'today_transactions' => Transaksi::whereDate('tanggal_transaksi', today())->count(),
                    'today_revenue' => Transaksi::whereDate('tanggal_transaksi', today())->sum('total_harga')
                ],
                'system' => [
                    'php_memory_usage' => memory_get_usage(true),
                    'php_memory_peak' => memory_get_peak_usage(true),
                    'php_memory_limit' => ini_get('memory_limit'),
                    'server_load' => sys_getloadavg()[0] ?? 'N/A'
                ]
            ]
        ]);
    }

    private function getTableCount()
    {
        try {
            $result = DB::select("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = ?", [
                config('database.connections.' . config('database.default') . '.database')
            ]);
            return $result[0]->count ?? 0;
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    private function getTotalRecords()
    {
        try {
            $tables = ['menus', 'bahans', 'transaksis', 'transaksi_details', 'karyawans'];
            $total = 0;
            
            foreach ($tables as $table) {
                $result = DB::select("SELECT COUNT(*) as count FROM {$table}");
                $total += $result[0]->count ?? 0;
            }
            
            return $total;
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    private function getDatabaseSize()
    {
        try {
            $result = DB::select("
                SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb 
                FROM information_schema.tables 
                WHERE table_schema = ?
            ", [config('database.connections.' . config('database.default') . '.database')]);
            
            return ($result[0]->size_mb ?? 0) . ' MB';
        } catch (\Exception $e) {
            return 'N/A';
        }
    }
}