<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Menu;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['karyawan', 'details.menu'])
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(20);
            
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $menus = Menu::with(['kategori', 'bahans'])
            ->where('status', '!=', 'tidak_tersedia')
            ->get();
        $karyawans = Karyawan::all();
        
        return view('admin.transaksi.create', compact('menus', 'karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            'metode_bayar' => 'required|in:Cash,Transfer,QRIS',
            'items' => 'required|array|min:1',
            'items.*.id_menu' => 'required|exists:menus,id_menu',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        
        try {
            // Validasi ketersediaan semua menu
            $totalHarga = 0;
            $menuItems = [];
            
            foreach ($request->items as $item) {
                $menu = Menu::with('bahans')->find($item['id_menu']);
                $quantity = $item['jumlah'];
                
                // Check availability
                $availability = $menu->checkAvailability($quantity);
                if (!$availability['can_make']) {
                    $missingItems = collect($availability['missing_ingredients'])
                        ->pluck('bahan')->join(', ');
                    
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', "Menu {$menu->nama_menu} tidak dapat dibuat. Bahan yang kurang: {$missingItems}");
                }
                
                $subTotal = $menu->harga * $quantity;
                $totalHarga += $subTotal;
                
                $menuItems[] = [
                    'menu' => $menu,
                    'jumlah' => $quantity,
                    'harga_satuan' => $menu->harga,
                    'sub_total' => $subTotal
                ];
            }

            // Create transaksi
            $transaksi = Transaksi::create([
                'id_karyawan' => $request->id_karyawan,
                'tanggal_transaksi' => now(),
                'total_harga' => $totalHarga,
                'metode_bayar' => $request->metode_bayar
            ]);

            // Create transaksi details (ini akan otomatis memotong stok melalui event listener)
            foreach ($menuItems as $item) {
                TransaksiDetail::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_menu' => $item['menu']->id_menu,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'sub_total' => $item['sub_total']
                ]);
            }

            DB::commit();
            
            return redirect()->route('admin.transaksi.show', $transaksi->id_transaksi)
                ->with('success', 'Transaksi berhasil dibuat dan stok bahan telah dipotong');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['karyawan', 'details.menu.bahans'])
            ->findOrFail($id);
            
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::with('details')->findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            // Delete details first (ini akan otomatis mengembalikan stok melalui event listener)
            $transaksi->details()->delete();
            
            // Delete transaksi
            $transaksi->delete();
            
            DB::commit();
            
            return redirect()->route('admin.transaksi.index')
                ->with('success', 'Transaksi berhasil dihapus dan stok bahan telah dikembalikan');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // API untuk mendapatkan info menu dan ketersediaan
    public function getMenuInfo($id)
    {
        $menu = Menu::with(['kategori', 'bahans'])->find($id);
        
        if (!$menu) {
            return response()->json(['error' => 'Menu tidak ditemukan'], 404);
        }
        
        $availability = $menu->checkAvailability(1);
        
        return response()->json([
            'menu' => $menu,
            'availability' => $availability,
            'status' => $menu->getStatus(),
            'status_text' => $menu->getStatusText()
        ]);
    }

    // API untuk check ketersediaan multiple menu
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id_menu' => 'required|exists:menus,id_menu',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $results = [];
        $allAvailable = true;

        foreach ($request->items as $item) {
            $menu = Menu::with('bahans')->find($item['id_menu']);
            $availability = $menu->checkAvailability($item['jumlah']);
            
            $results[] = [
                'id_menu' => $item['id_menu'],
                'nama_menu' => $menu->nama_menu,
                'jumlah' => $item['jumlah'],
                'availability' => $availability
            ];
            
            if (!$availability['can_make']) {
                $allAvailable = false;
            }
        }

        return response()->json([
            'all_available' => $allAvailable,
            'items' => $results
        ]);
    }
}