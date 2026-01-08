<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $primaryKey = 'id_transaksi';
    
    protected $fillable = [
        'id_karyawan',
        'tanggal_transaksi',
        'total_harga',
        'metode_bayar',
        'nomor_meja',
        'status_pembayaran'
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'total_harga' => 'decimal:2'
    ];

    // Event listeners
    protected static function boot()
    {
        parent::boot();

        // Saat transaksi penjualan dibuat dan sudah dibayar, tambah saldo kas
        static::created(function ($transaksi) {
            if ($transaksi->status_pembayaran === 'sudah_bayar') {
                $kas = \App\Models\Kas::first();
                if ($kas) {
                    $kas->increment('saldo', $transaksi->total_harga);
                }
            }
        });

        // Saat status pembayaran berubah menjadi sudah_bayar, tambah saldo kas
        static::updated(function ($transaksi) {
            if ($transaksi->isDirty('status_pembayaran')) {
                $kas = \App\Models\Kas::first();
                if ($kas) {
                    if ($transaksi->status_pembayaran === 'sudah_bayar' && $transaksi->getOriginal('status_pembayaran') === 'belum_bayar') {
                        // Pembayaran baru dilakukan, tambah saldo
                        $kas->increment('saldo', $transaksi->total_harga);
                    } elseif ($transaksi->status_pembayaran === 'belum_bayar' && $transaksi->getOriginal('status_pembayaran') === 'sudah_bayar') {
                        // Pembayaran dibatalkan, kurangi saldo
                        $kas->decrement('saldo', $transaksi->total_harga);
                    }
                }
            }
        });

        // Saat transaksi penjualan dihapus, kurangi saldo kas (hanya jika sudah dibayar)
        static::deleted(function ($transaksi) {
            if ($transaksi->status_pembayaran === 'sudah_bayar') {
                $kas = \App\Models\Kas::first();
                if ($kas) {
                    $kas->decrement('saldo', $transaksi->total_harga);
                }
            }
        });
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    public function details()
    {
        return $this->hasMany(TransaksiDetail::class, 'id_transaksi');
    }
}
