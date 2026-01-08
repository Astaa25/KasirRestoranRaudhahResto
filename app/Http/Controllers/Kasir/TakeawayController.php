<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class TakeawayController extends Controller
{
    public function index()
    {
        // Generate 10 takeaway slots
        $takeaways = [];
        for ($i = 1; $i <= 10; $i++) {
            // Cek apakah takeaway memiliki transaksi yang belum dibayar
            $transaksiAktif = Transaksi::where('nomor_meja', 'Takeaway ' . $i)
                ->where('status_pembayaran', 'belum_bayar')
                ->first();
            
            $takeaways[] = [
                'nomor' => 'Takeaway ' . $i,
                'display_number' => $i,
                'status' => $transaksiAktif ? 'terisi' : 'kosong',
                'transaksi_id' => $transaksiAktif ? $transaksiAktif->id_transaksi : null,
                'total_bill' => $transaksiAktif ? $transaksiAktif->total_harga : 0
            ];
        }
        
        return view('kasir.takeaway.index', compact('takeaways'));
    }
    
    public function pilihTakeaway($nomor)
    {
        $nomorTakeaway = 'Takeaway ' . $nomor;
        
        // Cek apakah takeaway sudah memiliki transaksi aktif
        $transaksiAktif = Transaksi::where('nomor_meja', $nomorTakeaway)
            ->where('status_pembayaran', 'belum_bayar')
            ->first();
        
        if ($transaksiAktif) {
            // Jika ada transaksi aktif, lanjutkan transaksi tersebut
            return redirect()->route('kasir.transaksi.create', [
                'meja' => $nomorTakeaway, 
                'transaksi_id' => $transaksiAktif->id_transaksi
            ]);
        } else {
            // Jika takeaway kosong, buat transaksi baru
            return redirect()->route('kasir.transaksi.create', ['meja' => $nomorTakeaway]);
        }
    }
}