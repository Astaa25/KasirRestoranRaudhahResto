<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Bahan;

class TransaksiKasirController extends Controller
{
    /**
     * Add menu to cart and reduce stock immediately
     */
    public function addToCart(Request $request)
    {
        try {
            \DB::beginTransaction();
            
            $menuId = $request->id_menu;
            $quantity = $request->quantity ?? 1;
            $nomorMeja = $request->nomor_meja;
            
            // Get menu with ingredients
            $menu = Menu::with('bahans')->find($menuId);
            if (!$menu) {
                return response()->json(['success' => false, 'message' => 'Menu tidak ditemukan']);
            }
            
            // Check stock availability with lock
            foreach ($menu->bahans as $bahan) {
                $currentBahan = Bahan::lockForUpdate()->find($bahan->id_bahan);
                $needed = $bahan->pivot->jumlah_dibutuhkan * $quantity;
                
                if ($currentBahan->stok < $needed) {
                    \DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok tidak mencukupi',
                        'bahan' => $currentBahan->nama_bahan,
                        'needed' => $needed,
                        'available' => $currentBahan->stok
                    ]);
                }
            }
            
            // Find or create temporary transaction
            $transaksi = Transaksi::where('nomor_meja', $nomorMeja)
                                 ->where('status_pembayaran', 'belum_bayar')
                                 ->first();
            
            if (!$transaksi) {
                // Ensure we have a valid numeric ID
                $karyawanId = auth()->user()->id_karyawan;
                if (!is_numeric($karyawanId)) {
                    throw new \Exception('Invalid karyawan ID: ' . $karyawanId);
                }
                
                $transaksi = Transaksi::create([
                    'nomor_meja' => $nomorMeja,
                    'id_karyawan' => (int) $karyawanId, // Pastikan ini angka, bukan string
                    'tanggal_transaksi' => now(),
                    'total_harga' => 0,
                    'metode_bayar' => 'Cash',
                    'status_pembayaran' => 'belum_bayar'
                ]);
            }
            
            // Check if menu already in cart
            $existingDetail = TransaksiDetail::where('id_transaksi', $transaksi->id_transaksi)
                                           ->where('id_menu', $menuId)
                                           ->first();
            
            if ($existingDetail) {
                // Update quantity - stock will be reduced automatically via model event
                $existingDetail->update([
                    'jumlah' => $existingDetail->jumlah + $quantity,
                    'sub_total' => ($existingDetail->jumlah + $quantity) * $menu->harga
                ]);
            } else {
                // Create new detail - stock will be reduced automatically via model event
                TransaksiDetail::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_menu' => $menuId,
                    'jumlah' => $quantity,
                    'harga_satuan' => $menu->harga,
                    'sub_total' => $quantity * $menu->harga
                ]);
            }
            
            // Update transaction total
            $transaksi->update([
                'total_harga' => $transaksi->details()->sum('sub_total')
            ]);
            
            // Get updated menu status
            $menu->refresh();
            $menuStatus = $this->getMenuStatus($menu);
            
            \DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Menu berhasil ditambahkan',
                'menu_status' => $menuStatus,
                'cart_total' => $transaksi->details()->sum('sub_total')
            ]);
            
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Remove menu from cart and restore stock immediately
     */
    public function removeFromCart(Request $request)
    {
        try {
            \DB::beginTransaction();
            
            $menuId = $request->id_menu;
            $quantity = $request->quantity ?? 1;
            $nomorMeja = $request->nomor_meja;
            
            // Find transaction
            $transaksi = Transaksi::where('nomor_meja', $nomorMeja)
                                 ->where('status_pembayaran', 'belum_bayar')
                                 ->first();
            
            if (!$transaksi) {
                return response()->json(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
            }
            
            // Find detail
            $detail = TransaksiDetail::where('id_transaksi', $transaksi->id_transaksi)
                                   ->where('id_menu', $menuId)
                                   ->first();
            
            if (!$detail) {
                return response()->json(['success' => false, 'message' => 'Menu tidak ada di pesanan']);
            }
            
            $menu = Menu::find($menuId);
            
            if ($detail->jumlah <= $quantity) {
                // Remove completely - stock will be restored via model event
                $detail->delete();
            } else {
                // Reduce quantity - stock will be restored via model event
                $detail->update([
                    'jumlah' => $detail->jumlah - $quantity,
                    'sub_total' => ($detail->jumlah - $quantity) * $menu->harga
                ]);
            }
            
            // Update transaction total
            $transaksi->update([
                'total_harga' => $transaksi->details()->sum('sub_total')
            ]);
            
            // Get updated menu status
            $menu->refresh();
            $menuStatus = $this->getMenuStatus($menu);
            
            \DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Menu berhasil dikurangi',
                'menu_status' => $menuStatus,
                'cart_total' => $transaksi->details()->sum('sub_total')
            ]);
            
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Get current menu status for real-time updates
     */
    private function getMenuStatus($menu)
    {
        $status = $menu->getStatus();
        $canMakePortions = $menu->getMaxPortions();
        
        return [
            'id_menu' => $menu->id_menu,
            'status' => $status,
            'status_text' => $menu->getStatusText(),
            'status_color' => $menu->getStatusColor(),
            'can_make_portions' => $canMakePortions,
            'is_available' => $status !== 'tidak_tersedia',
            'is_limited' => $status === 'terbatas'
        ];
    }
    
    /**
     * Get all menu statuses for page refresh
     */
    public function getMenuStatuses()
    {
        $menus = Menu::with('bahans')->get();
        $statuses = [];
        
        foreach ($menus as $menu) {
            $statuses[] = $this->getMenuStatus($menu);
        }
        
        return response()->json([
            'success' => true,
            'menu_statuses' => $statuses
        ]);
    }
    
    public function create(Request $request)
    {
        $nomorMeja = $request->get('meja', 1);
        $transaksiId = $request->get('transaksi_id');
        
        // Auto cleanup: Hapus transaksi orphan yang mungkin ada (tanpa detail)
        $this->cleanupOrphanTransactions($nomorMeja);
        
        // Ambil semua kategori dengan menu dan bahan
        $kategoris = KategoriMenu::with(['menus' => function($query) {
            $query->with(['bahans' => function($bahanQuery) {
                $bahanQuery->select('bahans.*', 'menu_bahan.jumlah_dibutuhkan');
            }])->orderBy('nama_menu');
        }])->orderBy('nama_kategori')->get();
        
        // Ambil semua menu terurut A-Z untuk tampilan "Semua Menu"
        $allMenus = Menu::with(['kategori', 'bahans' => function($bahanQuery) {
            $bahanQuery->select('bahans.*', 'menu_bahan.jumlah_dibutuhkan');
        }])->orderBy('nama_menu')->get();
        
        // Jika ada transaksi yang sedang berjalan, ambil datanya
        $transaksiAktif = null;
        $orderItems = [];
        
        if ($transaksiId) {
            $transaksiAktif = Transaksi::with('details.menu')->find($transaksiId);
            if ($transaksiAktif) {
                foreach ($transaksiAktif->details as $detail) {
                    $orderItems[] = [
                        'id_menu' => $detail->id_menu,
                        'nama' => $detail->menu->nama_menu,
                        'harga' => $detail->harga_satuan,
                        'jumlah' => $detail->jumlah
                    ];
                }
            }
        }
        
        return view('kasir.transaksi.create', compact('kategoris', 'allMenus', 'nomorMeja', 'transaksiAktif', 'orderItems'));
    }
    
    private function cleanupOrphanTransactions($nomorMeja = null)
    {
        try {
            $query = Transaksi::whereDoesntHave('details')
                ->where('status_pembayaran', 'belum_bayar')
                ->where('created_at', '<', now()->subMinutes(30)); // Hapus yang lebih dari 30 menit
            
            if ($nomorMeja) {
                $query->where('nomor_meja', $nomorMeja);
            }
            
            $orphanTransactions = $query->get();
            
            foreach ($orphanTransactions as $transaction) {
                \Log::info("Auto cleanup: Menghapus transaksi orphan ID: {$transaction->id_transaksi}, Meja: {$transaction->nomor_meja}");
                $transaction->delete();
            }
            
        } catch (\Exception $e) {
            \Log::error('Auto cleanup error: ' . $e->getMessage());
        }
    }
    
    public function getMenuInfo($id)
    {
        $menu = Menu::with(['kategori', 'bahans'])->find($id);
        
        if (!$menu) {
            return response()->json(['error' => 'Menu tidak ditemukan'], 404);
        }
        
        // Cek ketersediaan stok
        $availability = $menu->checkAvailability(1);
        $maxQuantity = $menu->getMaxQuantity();
        
        return response()->json([
            'id' => $menu->id_menu,
            'nama' => $menu->nama_menu,
            'harga' => $menu->harga,
            'kategori' => $menu->kategori->nama_kategori,
            'can_make' => $availability['can_make'],
            'max_quantity' => $maxQuantity,
            'missing_ingredients' => $availability['missing_ingredients'],
            'status' => $menu->getStatus(),
            'status_text' => $menu->getStatusText()
        ]);
    }
    
    public function store(Request $request)
    {
        try {
            $request->validate([
                'meja' => 'required',
                'items' => 'required|array|min:1',
                'items.*.id_menu' => 'required|exists:menus,id_menu',
                'items.*.jumlah' => 'required|integer|min:1',
                'action' => 'required|in:save_order,process_payment'
            ]);
            
            $totalHarga = 0;
            
            // Calculate total price
            foreach ($request->items as $item) {
                $menu = Menu::find($item['id_menu']);
                if (!$menu) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Menu dengan ID ' . $item['id_menu'] . ' tidak ditemukan'
                    ], 404);
                }
                
                $totalHarga += $menu->harga * $item['jumlah'];
            }
            
            // Cek apakah sudah ada transaksi untuk meja ini
            $transaksi = Transaksi::where('nomor_meja', $request->meja)
                ->where('status_pembayaran', 'belum_bayar')
                ->first();
            
            // Mulai database transaction
            \DB::beginTransaction();
            
            try {
                // Skip stock validation here because stock was already reduced when adding to cart
                // This prevents double-checking stock that was already reserved
                
                // Jika ada transaksi lama, kembalikan stok dari detail lama
                if ($transaksi) {
                    $oldDetails = TransaksiDetail::where('id_transaksi', $transaksi->id_transaksi)->get();
                    foreach ($oldDetails as $detail) {
                        $oldMenu = Menu::with('bahans')->find($detail->id_menu);
                        if ($oldMenu) {
                            // Kembalikan stok bahan
                            foreach ($oldMenu->bahans as $bahan) {
                                $needed = $bahan->pivot->jumlah_dibutuhkan * $detail->jumlah;
                                $bahan->update(['stok' => $bahan->stok + $needed]);
                            }
                        }
                    }
                }
                
                if (!$transaksi) {
                    // Ensure we have a valid numeric ID
                    $karyawanId = auth()->user()->id_karyawan;
                    if (!is_numeric($karyawanId)) {
                        throw new \Exception('Invalid karyawan ID: ' . $karyawanId);
                    }
                    
                    // Buat transaksi baru
                    $transaksi = Transaksi::create([
                        'id_karyawan' => (int) $karyawanId, // Ensure it's an integer
                        'tanggal_transaksi' => now(),
                        'total_harga' => $totalHarga,
                        'metode_bayar' => $request->metode_bayar ?? 'Cash',
                        'nomor_meja' => $request->meja,
                        'status_pembayaran' => 'belum_bayar'
                    ]);
                } else {
                    // Update transaksi yang sudah ada
                    $transaksi->update([
                        'total_harga' => $totalHarga,
                        'metode_bayar' => $request->metode_bayar ?? $transaksi->metode_bayar
                    ]);
                    
                    // Hapus detail lama
                    $transaksi->details()->delete();
                }
                
                // Buat detail transaksi baru (stok akan dipotong otomatis via model event)
                foreach ($request->items as $item) {
                    $menu = Menu::find($item['id_menu']);
                    
                    // Buat detail transaksi - stok akan dipotong otomatis di TransaksiDetail::created()
                    TransaksiDetail::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_menu' => $item['id_menu'],
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $menu->harga,
                        'sub_total' => $menu->harga * $item['jumlah']
                    ]);
                }
                
                if ($request->action === 'process_payment') {
                    // Proses pembayaran - stok sudah dipotong, tidak perlu dikembalikan
                    $transaksi->update(['status_pembayaran' => 'sudah_bayar']);
                    
                    \DB::commit();
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Pembayaran berhasil diproses',
                        'action' => 'payment_completed'
                    ]);
                } else {
                    // Simpan pesanan - stok sudah dipotong untuk reservasi
                    \DB::commit();
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Pesanan berhasil disimpan',
                        'action' => 'order_saved',
                        'transaksi_id' => $transaksi->id_transaksi
                    ]);
                }
                
            } catch (\Exception $e) {
                \DB::rollback();
                throw $e;
            }
        
        } catch (\Exception $e) {
            \Log::error('Kasir transaction error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function cancel(Request $request)
    {
        try {
            $transaksiId = $request->get('transaksi_id');
            
            if (!$transaksiId) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID transaksi tidak ditemukan'
                ], 400);
            }
            
            $transaksi = Transaksi::with('details.menu.bahans')->find($transaksiId);
            
            if (!$transaksi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan'
                ], 404);
            }
            
            if ($transaksi->status_pembayaran === 'sudah_bayar') {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi yang sudah dibayar tidak dapat dibatalkan'
                ], 400);
            }
            
            \DB::beginTransaction();
            
            try {
                // Kembalikan stok bahan
                foreach ($transaksi->details as $detail) {
                    $menu = $detail->menu;
                    if ($menu && $menu->bahans) {
                        foreach ($menu->bahans as $bahan) {
                            $needed = $bahan->pivot->jumlah_dibutuhkan * $detail->jumlah;
                            $bahan->update(['stok' => $bahan->stok + $needed]);
                            
                            \Log::info("Mengembalikan stok bahan {$bahan->nama_bahan}: +{$needed} (total: {$bahan->stok})");
                        }
                    }
                }
                
                // Hapus detail transaksi
                $transaksi->details()->delete();
                
                // Hapus transaksi
                $transaksi->delete();
                
                \DB::commit();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil dibatalkan dan stok dikembalikan'
                ]);
                
            } catch (\Exception $e) {
                \DB::rollback();
                throw $e;
            }
            
        } catch (\Exception $e) {
            \Log::error('Cancel transaction error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membatalkan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}