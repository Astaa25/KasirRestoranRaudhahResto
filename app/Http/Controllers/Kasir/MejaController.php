<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class MejaController extends Controller
{
    public function index()
    {
        // Generate 30 meja
        $mejas = [];
        for ($i = 1; $i <= 30; $i++) {
            // Cek apakah meja memiliki transaksi yang belum dibayar
            $transaksiAktif = Transaksi::where('nomor_meja', $i)
                ->where('status_pembayaran', 'belum_bayar')
                ->first();
            
            $mejas[] = [
                'nomor' => $i,
                'status' => $transaksiAktif ? 'terisi' : 'kosong',
                'transaksi_id' => $transaksiAktif ? $transaksiAktif->id_transaksi : null,
                'total_bill' => $transaksiAktif ? $transaksiAktif->total_harga : 0
            ];
        }
        
        // Clear welcome animation flag after page is loaded
        if (session('show_welcome_animation')) {
            session()->forget('show_welcome_animation');
        }
        
        return view('kasir.meja.index', compact('mejas'));
    }
    
    public function pilihMeja($nomor)
    {
        // Cek apakah meja sudah memiliki transaksi aktif
        $transaksiAktif = Transaksi::where('nomor_meja', $nomor)
            ->where('status_pembayaran', 'belum_bayar')
            ->first();
        
        if ($transaksiAktif) {
            // Jika ada transaksi aktif, lanjutkan transaksi tersebut
            return redirect()->route('kasir.transaksi.create', [
                'meja' => $nomor, 
                'transaksi_id' => $transaksiAktif->id_transaksi
            ]);
        } else {
            // Jika meja kosong, buat transaksi baru
            return redirect()->route('kasir.transaksi.create', ['meja' => $nomor]);
        }
    }
    

}