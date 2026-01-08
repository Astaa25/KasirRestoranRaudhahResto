<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransaksiBeli;
use App\Models\TransaksiBeliDetail;
use App\Models\Supplier;
use App\Models\Bahan;
use App\Models\Karyawan;
use App\Models\Kas;
use Illuminate\Support\Facades\DB;

class TransaksiBeliController extends Controller
{
    public function index()
    {
        $transaksiBeli = TransaksiBeli::with(['supplier', 'karyawan'])
            ->orderBy('tanggal_beli', 'desc')
            ->paginate(20);
            
        $kas = Kas::first();
        if ($kas) {
            $kas->syncSaldo(); // Sync saldo with actual transactions
        }
        
        return view('admin.transaksi-beli.index', compact('transaksiBeli', 'kas'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $bahans = Bahan::with('supplier')->orderBy('nama_bahan')->get();
        $karyawans = Karyawan::where('role', 'admin')->orderBy('nama')->get(); // Only admin
        $kas = Kas::first();
        if ($kas) {
            $kas->syncSaldo(); // Sync saldo with actual transactions
        }
        
        return view('admin.transaksi-beli.create', compact('suppliers', 'bahans', 'karyawans', 'kas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_supplier' => 'required|exists:suppliers,id_supplier',
            'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            'metode_bayar' => 'required|in:Cash,Transfer,Hutang',
            'catatan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id_bahan' => 'required|exists:bahans,id_bahan',
            'items.*.jumlah_beli' => 'required|numeric|min:0.001',
            'items.*.harga_satuan' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        
        try {
            // Calculate total
            $totalHarga = 0;
            foreach ($request->items as $item) {
                $totalHarga += $item['jumlah_beli'] * $item['harga_satuan'];
            }

            // Check kas balance if not hutang
            if ($request->metode_bayar !== 'Hutang') {
                $kas = Kas::first();
                if (!$kas || !$kas->hasSufficientBalance($totalHarga)) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Saldo kas tidak mencukupi. Saldo saat ini: ' . ($kas ? $kas->getFormattedSaldo() : 'Rp 0'));
                }
            }

            // Create transaksi beli
            $transaksiBeli = TransaksiBeli::create([
                'nomor_transaksi' => TransaksiBeli::generateNomorTransaksi(),
                'id_supplier' => $request->id_supplier,
                'id_karyawan' => $request->id_karyawan,
                'tanggal_beli' => now(), // Real-time datetime
                'total_harga' => $totalHarga,
                'metode_bayar' => $request->metode_bayar,
                'catatan' => $request->catatan
            ]);

            // Create details (ini akan otomatis menambah stok bahan)
            foreach ($request->items as $item) {
                TransaksiBeliDetail::create([
                    'id_transaksi_beli' => $transaksiBeli->id_transaksi_beli,
                    'id_bahan' => $item['id_bahan'],
                    'jumlah_beli' => $item['jumlah_beli'],
                    'harga_satuan' => $item['harga_satuan']
                ]);
            }

            DB::commit();
            
            return redirect()->route('admin.transaksi-beli.show', $transaksiBeli->id_transaksi_beli)
                ->with('success', 'Transaksi pembelian berhasil! Stok bahan telah ditambahkan dan saldo kas telah dikurangi.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $transaksiBeli = TransaksiBeli::with(['supplier', 'karyawan', 'details.bahan'])
            ->findOrFail($id);
            
        return view('admin.transaksi-beli.show', compact('transaksiBeli'));
    }

    public function printStruk($id)
    {
        $transaksiBeli = TransaksiBeli::with(['supplier', 'karyawan', 'details.bahan'])
            ->findOrFail($id);
            
        return view('admin.transaksi-beli.struk', compact('transaksiBeli'));
    }

    public function destroy($id)
    {
        $transaksiBeli = TransaksiBeli::with('details')->findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            // Delete details first (ini akan otomatis mengurangi stok bahan)
            $transaksiBeli->details()->delete();
            
            // Delete transaksi (ini akan otomatis mengembalikan saldo kas)
            $transaksiBeli->delete();
            
            DB::commit();
            
            return redirect()->route('admin.transaksi-beli.index')
                ->with('success', 'Transaksi pembelian berhasil dihapus. Stok bahan dan saldo kas telah dikembalikan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // API untuk mendapatkan info bahan
    public function getBahanInfo($id)
    {
        $bahan = Bahan::with('supplier')->find($id);
        
        if (!$bahan) {
            return response()->json(['error' => 'Bahan tidak ditemukan'], 404);
        }
        
        return response()->json([
            'bahan' => $bahan,
            'current_stock' => $bahan->stok,
            'current_price' => $bahan->harga_per_satuan,
            'satuan' => $bahan->satuan
        ]);
    }
}