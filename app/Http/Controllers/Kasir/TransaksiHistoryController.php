<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiHistoryController extends Controller
{
    public function index()
    {
        // Ambil transaksi yang sudah dibayar, urutkan dari yang terbaru
        $transaksis = Transaksi::with(['karyawan', 'details.menu'])
            ->where('status_pembayaran', 'sudah_bayar')
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(20);
        
        return view('kasir.transaksi.history', compact('transaksis'));
    }
    
    public function show($id)
    {
        $transaksi = Transaksi::with(['karyawan', 'details.menu'])
            ->where('id_transaksi', $id)
            ->where('status_pembayaran', 'sudah_bayar')
            ->firstOrFail();
        
        return view('kasir.transaksi.show', compact('transaksi'));
    }
    
    public function print($id)
    {
        $transaksi = Transaksi::with(['karyawan', 'details.menu'])
            ->where('id_transaksi', $id)
            ->where('status_pembayaran', 'sudah_bayar')
            ->firstOrFail();
        
        return view('kasir.transaksi.print', compact('transaksi'));
    }
}