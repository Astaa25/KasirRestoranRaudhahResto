<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\TransaksiBeli;
use App\Models\Menu;
use App\Models\Karyawan;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index');
    }

    public function harian(Request $request)
    {
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));
        
        $transaksis = Transaksi::with(['karyawan', 'details.menu'])
            ->whereDate('tanggal_transaksi', $tanggal)
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        // Data pengeluaran
        $transaksiBelis = TransaksiBeli::with(['supplier', 'karyawan', 'details.bahan'])
            ->whereDate('tanggal_beli', $tanggal)
            ->where('metode_bayar', '!=', 'Hutang') // Hanya yang mengurangi kas
            ->orderBy('tanggal_beli', 'desc')
            ->get();

        $summary = [
            'total_transaksi' => $transaksis->count(),
            'total_pendapatan' => $transaksis->sum('total_harga'),
            'total_pengeluaran' => $transaksiBelis->sum('total_harga'),
            'keuntungan_bersih' => $transaksis->sum('total_harga') - $transaksiBelis->sum('total_harga'),
            'rata_rata_transaksi' => $transaksis->count() > 0 ? $transaksis->sum('total_harga') / $transaksis->count() : 0,
            'menu_terlaris' => $this->getMenuTerlaris($tanggal, 'daily'),
            'kasir_terbaik' => $this->getKasirTerbaik($tanggal, 'daily')
        ];

        if ($request->get('print') == 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.harian-pdf', compact('transaksis', 'transaksiBelis', 'summary', 'tanggal'));
            return $pdf->download('laporan-harian-' . $tanggal . '.pdf');
        }

        return view('admin.laporan.harian', compact('transaksis', 'transaksiBelis', 'summary', 'tanggal'));
    }

    public function mingguan(Request $request)
    {
        $minggu = $request->get('minggu', now()->format('Y-\WW'));
        $year = substr($minggu, 0, 4);
        $week = substr($minggu, 6, 2);
        
        $startDate = Carbon::now()->setISODate($year, $week)->startOfWeek();
        $endDate = Carbon::now()->setISODate($year, $week)->endOfWeek();

        $transaksis = Transaksi::with(['karyawan', 'details.menu'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        // Data pengeluaran
        $transaksiBelis = TransaksiBeli::with(['supplier', 'karyawan', 'details.bahan'])
            ->whereBetween('tanggal_beli', [$startDate, $endDate])
            ->where('metode_bayar', '!=', 'Hutang')
            ->orderBy('tanggal_beli', 'desc')
            ->get();

        $dailyData = [];
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $dayTransaksis = $transaksis->filter(function($t) use ($date) {
                return $t->tanggal_transaksi->format('Y-m-d') == $date->format('Y-m-d');
            });
            
            $dayBelis = $transaksiBelis->filter(function($t) use ($date) {
                return $t->tanggal_beli->format('Y-m-d') == $date->format('Y-m-d');
            });
            
            $pendapatan = $dayTransaksis->sum('total_harga');
            $pengeluaran = $dayBelis->sum('total_harga');
            
            $dailyData[] = [
                'tanggal' => $date->format('Y-m-d'),
                'hari' => $date->format('l'),
                'total_transaksi' => $dayTransaksis->count(),
                'total_pendapatan' => $pendapatan,
                'total_pengeluaran' => $pengeluaran,
                'keuntungan_bersih' => $pendapatan - $pengeluaran
            ];
        }

        $summary = [
            'total_transaksi' => $transaksis->count(),
            'total_pendapatan' => $transaksis->sum('total_harga'),
            'total_pengeluaran' => $transaksiBelis->sum('total_harga'),
            'keuntungan_bersih' => $transaksis->sum('total_harga') - $transaksiBelis->sum('total_harga'),
            'rata_rata_harian' => $transaksis->sum('total_harga') / 7,
            'hari_terbaik' => collect($dailyData)->sortByDesc('total_pendapatan')->first(),
            'menu_terlaris' => $this->getMenuTerlaris($startDate, 'weekly', $endDate),
            'kasir_terbaik' => $this->getKasirTerbaik($startDate, 'weekly', $endDate)
        ];

        if ($request->get('print') == 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.mingguan-pdf', compact('transaksis', 'transaksiBelis', 'summary', 'dailyData', 'startDate', 'endDate'));
            return $pdf->download('laporan-mingguan-' . $minggu . '.pdf');
        }

        return view('admin.laporan.mingguan', compact('transaksis', 'transaksiBelis', 'summary', 'dailyData', 'startDate', 'endDate', 'minggu'));
    }

    public function bulanan(Request $request)
    {
        $bulan = $request->get('bulan', now()->format('Y-m'));
        $year = substr($bulan, 0, 4);
        $month = substr($bulan, 5, 2);
        
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $transaksis = Transaksi::with(['karyawan', 'details.menu'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        // Data pengeluaran
        $transaksiBelis = TransaksiBeli::with(['supplier', 'karyawan', 'details.bahan'])
            ->whereBetween('tanggal_beli', [$startDate, $endDate])
            ->where('metode_bayar', '!=', 'Hutang')
            ->orderBy('tanggal_beli', 'desc')
            ->get();

        $weeklyData = [];
        $currentWeek = $startDate->copy()->startOfWeek();
        $weekNumber = 1;
        
        while ($currentWeek <= $endDate) {
            $weekEnd = $currentWeek->copy()->endOfWeek();
            if ($weekEnd > $endDate) $weekEnd = $endDate;
            
            $weekTransaksis = $transaksis->filter(function($t) use ($currentWeek, $weekEnd) {
                return $t->tanggal_transaksi >= $currentWeek && $t->tanggal_transaksi <= $weekEnd;
            });
            
            $weekBelis = $transaksiBelis->filter(function($t) use ($currentWeek, $weekEnd) {
                return $t->tanggal_beli >= $currentWeek && $t->tanggal_beli <= $weekEnd;
            });
            
            $pendapatan = $weekTransaksis->sum('total_harga');
            $pengeluaran = $weekBelis->sum('total_harga');
            
            $weeklyData[] = [
                'minggu' => $weekNumber,
                'periode' => $currentWeek->format('d/m') . ' - ' . $weekEnd->format('d/m'),
                'total_transaksi' => $weekTransaksis->count(),
                'total_pendapatan' => $pendapatan,
                'total_pengeluaran' => $pengeluaran,
                'keuntungan_bersih' => $pendapatan - $pengeluaran
            ];
            
            $currentWeek->addWeek();
            $weekNumber++;
        }

        $summary = [
            'total_transaksi' => $transaksis->count(),
            'total_pendapatan' => $transaksis->sum('total_harga'),
            'total_pengeluaran' => $transaksiBelis->sum('total_harga'),
            'keuntungan_bersih' => $transaksis->sum('total_harga') - $transaksiBelis->sum('total_harga'),
            'rata_rata_mingguan' => $transaksis->sum('total_harga') / count($weeklyData),
            'minggu_terbaik' => collect($weeklyData)->sortByDesc('total_pendapatan')->first(),
            'menu_terlaris' => $this->getMenuTerlaris($startDate, 'monthly', $endDate),
            'kasir_terbaik' => $this->getKasirTerbaik($startDate, 'monthly', $endDate)
        ];

        if ($request->get('print') == 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.bulanan-pdf', compact('transaksis', 'transaksiBelis', 'summary', 'weeklyData', 'startDate', 'endDate'));
            return $pdf->download('laporan-bulanan-' . $bulan . '.pdf');
        }

        return view('admin.laporan.bulanan', compact('transaksis', 'transaksiBelis', 'summary', 'weeklyData', 'startDate', 'endDate', 'bulan'));
    }

    public function tahunan(Request $request)
    {
        $tahun = $request->get('tahun', now()->year);
        
        $startDate = Carbon::createFromDate($tahun, 1, 1)->startOfYear();
        $endDate = Carbon::createFromDate($tahun, 12, 31)->endOfYear();

        // Untuk pagination detail transaksi
        $transaksis = Transaksi::with(['karyawan', 'details.menu'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(20);

        // Untuk summary dan monthly data, ambil semua data
        $allTransaksis = Transaksi::with(['karyawan', 'details.menu'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        // Data pengeluaran
        $transaksiBelis = TransaksiBeli::with(['supplier', 'karyawan', 'details.bahan'])
            ->whereBetween('tanggal_beli', [$startDate, $endDate])
            ->where('metode_bayar', '!=', 'Hutang')
            ->orderBy('tanggal_beli', 'desc')
            ->get();

        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthStart = Carbon::createFromDate($tahun, $month, 1)->startOfMonth();
            $monthEnd = Carbon::createFromDate($tahun, $month, 1)->endOfMonth();
            
            $monthTransaksis = $allTransaksis->filter(function($t) use ($monthStart, $monthEnd) {
                return $t->tanggal_transaksi >= $monthStart && $t->tanggal_transaksi <= $monthEnd;
            });
            
            $monthBelis = $transaksiBelis->filter(function($t) use ($monthStart, $monthEnd) {
                return $t->tanggal_beli >= $monthStart && $t->tanggal_beli <= $monthEnd;
            });
            
            $pendapatan = $monthTransaksis->sum('total_harga');
            $pengeluaran = $monthBelis->sum('total_harga');
            
            $monthlyData[] = [
                'bulan' => $monthStart->format('F'),
                'bulan_angka' => $month,
                'total_transaksi' => $monthTransaksis->count(),
                'total_pendapatan' => $pendapatan,
                'total_pengeluaran' => $pengeluaran,
                'keuntungan_bersih' => $pendapatan - $pengeluaran
            ];
        }

        $summary = [
            'total_transaksi' => $allTransaksis->count(),
            'total_pendapatan' => $allTransaksis->sum('total_harga'),
            'total_pengeluaran' => $transaksiBelis->sum('total_harga'),
            'keuntungan_bersih' => $allTransaksis->sum('total_harga') - $transaksiBelis->sum('total_harga'),
            'rata_rata_bulanan' => $allTransaksis->sum('total_harga') / 12,
            'bulan_terbaik' => collect($monthlyData)->sortByDesc('total_pendapatan')->first(),
            'menu_terlaris' => $this->getMenuTerlaris($startDate, 'yearly', $endDate),
            'kasir_terbaik' => $this->getKasirTerbaik($startDate, 'yearly', $endDate)
        ];

        if ($request->get('print') == 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.tahunan-pdf', compact('allTransaksis', 'transaksiBelis', 'summary', 'monthlyData', 'tahun'));
            return $pdf->download('laporan-tahunan-' . $tahun . '.pdf');
        }

        return view('admin.laporan.tahunan', compact('transaksis', 'transaksiBelis', 'summary', 'monthlyData', 'tahun'));
    }

    private function getMenuTerlaris($startDate, $period, $endDate = null)
    {
        $query = TransaksiDetail::with(['menu', 'transaksi'])
            ->whereHas('transaksi', function($q) use ($startDate, $period, $endDate) {
                if ($period == 'daily') {
                    $q->whereDate('tanggal_transaksi', $startDate);
                } else {
                    $q->whereBetween('tanggal_transaksi', [$startDate, $endDate]);
                }
            })
            ->selectRaw('id_menu, SUM(jumlah) as total_terjual')
            ->groupBy('id_menu')
            ->orderBy('total_terjual', 'desc')
            ->first();

        return $query ? [
            'menu' => $query->menu,
            'total_terjual' => $query->total_terjual
        ] : null;
    }

    private function getKasirTerbaik($startDate, $period, $endDate = null)
    {
        $query = Transaksi::with('karyawan');
        
        if ($period == 'daily') {
            $query->whereDate('tanggal_transaksi', $startDate);
        } else {
            $query->whereBetween('tanggal_transaksi', [$startDate, $endDate]);
        }

        $kasir = $query->selectRaw('id_karyawan, COUNT(*) as total_transaksi, SUM(total_harga) as total_pendapatan')
            ->groupBy('id_karyawan')
            ->orderBy('total_pendapatan', 'desc')
            ->first();

        return $kasir ? [
            'karyawan' => $kasir->karyawan,
            'total_transaksi' => $kasir->total_transaksi,
            'total_pendapatan' => $kasir->total_pendapatan
        ] : null;
    }
}