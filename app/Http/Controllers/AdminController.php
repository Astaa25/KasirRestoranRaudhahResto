<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Supplier;
use App\Models\Transaksi;
use App\Models\KategoriMenu;
use App\Models\Kas;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $user = Auth()->user();
        
        // Clear welcome animation flag after page is loaded
        if (session('show_welcome_animation')) {
            session()->forget('show_welcome_animation');
        }
        
        // Statistics
        $stats = [
            'total_karyawan' => Karyawan::count(),
            'total_menu' => Menu::count(),
            'total_bahan' => Bahan::count(),
            'total_supplier' => Supplier::count(),
            'total_kategori' => KategoriMenu::count(),
            'total_transaksi_hari_ini' => Transaksi::whereDate('tanggal_transaksi', today())->count(),
            'pendapatan_hari_ini' => Transaksi::whereDate('tanggal_transaksi', today())->sum('total_harga'),
            'pendapatan_bulan_ini' => Transaksi::whereMonth('tanggal_transaksi', now()->month)
                                              ->whereYear('tanggal_transaksi', now()->year)
                                              ->sum('total_harga'),
        ];

        // Low stock bahans (stok menipis: 0 < stok < stok_minimum)
        $lowStockBahans = Bahan::whereRaw('stok > 0 AND stok < stok_minimum')->with('supplier')->get();
        
        // Out of stock bahans (stok habis: stok = 0)
        $outOfStockBahans = Bahan::where('stok', '=', 0)->with('supplier')->get();
        
        // Unavailable menus (based on bahan stock) - using getStatus method
        $unavailableMenus = Menu::with(['kategori', 'bahans'])->get()->filter(function($menu) {
            return $menu->getStatus() === 'tidak_tersedia';
        });

        // Limited menus (terbatas)
        $limitedMenus = Menu::with(['kategori', 'bahans'])->get()->filter(function($menu) {
            return $menu->getStatus() === 'terbatas';
        });

        // Recent transactions
        $recentTransactions = Transaksi::with('karyawan')
                                      ->orderBy('tanggal_transaksi', 'desc')
                                      ->limit(5)
                                      ->get();

        // Top selling menus this month - with real-time calculation
        $topMenus = Menu::withSum(['transaksiDetails' => function($query) {
                        $query->whereHas('transaksi', function($q) {
                            $q->whereMonth('tanggal_transaksi', now()->month)
                              ->whereYear('tanggal_transaksi', now()->year)
                              ->where('status_pembayaran', 'sudah_bayar'); // Only paid transactions
                        });
                    }], 'jumlah')
                    ->having('transaksi_details_sum_jumlah', '>', 0)
                    ->orderBy('transaksi_details_sum_jumlah', 'desc')
                    ->limit(5)
                    ->get();

        // Chart data for dashboard
        $chartData = [
            'pendapatan_harian' => $this->getPendapatanHarian7Hari(),
            'hari_ramai' => $this->getHariRamai(),
        ];

        // Kas data with real-time calculation
        $kas = Kas::first();
        if ($kas) {
            $kas->syncSaldo(); // Sync saldo with actual transactions
        }

        return view('admin.dashboard', compact(
            'user', 
            'stats', 
            'lowStockBahans', 
            'outOfStockBahans', 
            'unavailableMenus',
            'limitedMenus',
            'recentTransactions',
            'topMenus',
            'chartData',
            'kas'
        ));
    }

    private function getPendapatanHarian7Hari()
    {
        $data = [];
        $labels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $pendapatan = Transaksi::whereDate('tanggal_transaksi', $date->format('Y-m-d'))
                ->sum('total_harga');
            
            $labels[] = $date->format('d/m');
            $data[] = $pendapatan;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getHariRamai()
    {
        // Urutan hari yang benar
        $urutanHari = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa', 
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        // Ambil data dari database
        $hariData = Transaksi::selectRaw('DAYNAME(tanggal_transaksi) as hari, COUNT(*) as total_transaksi')
            ->where('tanggal_transaksi', '>=', now()->subDays(30))
            ->groupBy('hari')
            ->get()
            ->keyBy('hari');

        $labels = [];
        $data = [];

        // Urutkan sesuai urutan hari yang benar
        foreach ($urutanHari as $hari) {
            $labels[] = $hariIndonesia[$hari];
            $data[] = isset($hariData[$hari]) ? $hariData[$hari]->total_transaksi : 0;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Get real-time dashboard stats for AJAX updates
     */
    public function getStats()
    {
        try {
            // Simple caching for 30 seconds to reduce database load
            $cacheKey = 'dashboard_stats_' . now()->format('Y-m-d-H-i') . '_' . floor(now()->second / 30);
            
            $stats = cache()->remember($cacheKey, 30, function() {
                return [
                    'total_transaksi_hari_ini' => Transaksi::whereDate('tanggal_transaksi', today())->count(),
                    'pendapatan_hari_ini' => Transaksi::whereDate('tanggal_transaksi', today())->sum('total_harga'),
                    'pendapatan_bulan_ini' => Transaksi::whereMonth('tanggal_transaksi', now()->month)
                                                      ->whereYear('tanggal_transaksi', now()->year)
                                                      ->sum('total_harga'),
                ];
            });

            $kas = Kas::first();
            if ($kas) {
                $kas->syncSaldo(); // Sync with real transactions
            }
            
            // Check for critical stock alerts (cached for 1 minute)
            $stockAlerts = cache()->remember('stock_alerts_' . now()->format('Y-m-d-H-i'), 60, function() {
                $alerts = [];
                $outOfStockBahans = Bahan::where('stok', '<=', 0)->get();
                
                foreach ($outOfStockBahans as $bahan) {
                    $alerts[] = [
                        'type' => 'out_of_stock',
                        'bahan' => $bahan->nama_bahan,
                        'message' => "Bahan {$bahan->nama_bahan} kehabisan stok"
                    ];
                }
                
                return $alerts;
            });

            return response()->json([
                'success' => true,
                'stats' => $stats,
                'kas' => $kas ? [
                    'saldo' => $kas->saldo,
                    'formatted_saldo' => $kas->getFormattedSaldo()
                ] : null,
                'stock_alerts' => $stockAlerts
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching dashboard stats: ' . $e->getMessage()
            ], 500);
        }
    }
}
