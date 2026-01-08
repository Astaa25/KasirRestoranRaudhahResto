<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiBeli extends Model
{
    protected $table = 'transaksi_belis';
    protected $primaryKey = 'id_transaksi_beli';
    
    protected $fillable = [
        'nomor_transaksi',
        'id_supplier',
        'id_karyawan',
        'tanggal_beli',
        'total_harga',
        'metode_bayar',
        'catatan'
    ];

    protected $casts = [
        'tanggal_beli' => 'datetime',
        'total_harga' => 'decimal:2'
    ];

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    public function details()
    {
        return $this->hasMany(TransaksiBeliDetail::class, 'id_transaksi_beli');
    }

    // Generate nomor transaksi otomatis
    public static function generateNomorTransaksi()
    {
        $year = date('Y');
        $month = date('m');
        
        $lastTransaksi = self::whereYear('tanggal_beli', $year)
                            ->whereMonth('tanggal_beli', $month)
                            ->orderBy('nomor_transaksi', 'desc')
                            ->first();
        
        if ($lastTransaksi) {
            $lastNumber = (int) substr($lastTransaksi->nomor_transaksi, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return 'TB-' . $year . $month . '-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    // Calculate total from details
    public function calculateTotal()
    {
        $this->total_harga = $this->details()->sum('sub_total');
        $this->save();
    }

    // Event listeners
    protected static function boot()
    {
        parent::boot();

        // Saat transaksi beli dibuat, kurangi saldo kas
        static::created(function ($transaksiBeli) {
            if ($transaksiBeli->metode_bayar !== 'Hutang') {
                $kas = Kas::first();
                if ($kas) {
                    $kas->decrement('saldo', $transaksiBeli->total_harga);
                }
            }
        });

        // Saat transaksi beli dihapus, kembalikan saldo kas
        static::deleted(function ($transaksiBeli) {
            if ($transaksiBeli->metode_bayar !== 'Hutang') {
                $kas = Kas::first();
                if ($kas) {
                    $kas->increment('saldo', $transaksiBeli->total_harga);
                }
            }
        });
    }
}