<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiBeliDetail extends Model
{
    protected $table = 'transaksi_beli_details';
    protected $primaryKey = 'id_detail_beli';
    
    protected $fillable = [
        'id_transaksi_beli',
        'id_bahan',
        'jumlah_beli',
        'harga_satuan',
        'sub_total'
    ];

    protected $casts = [
        'jumlah_beli' => 'decimal:3',
        'harga_satuan' => 'decimal:2',
        'sub_total' => 'decimal:2'
    ];

    // Accessor untuk kompatibilitas dengan view yang menggunakan 'jumlah'
    public function getJumlahAttribute()
    {
        return $this->attributes['jumlah_beli'] ?? 0;
    }

    // Relationships
    public function transaksiBeli()
    {
        return $this->belongsTo(TransaksiBeli::class, 'id_transaksi_beli');
    }

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan');
    }

    // Event listeners
    protected static function boot()
    {
        parent::boot();

        // Auto calculate sub_total when created/updated
        static::saving(function ($detail) {
            $detail->sub_total = $detail->jumlah_beli * $detail->harga_satuan;
        });

        // Saat detail dibuat, tambah stok bahan dan update menu status
        static::created(function ($detail) {
            $detail->addStockToBahan();
        });

        // Update transaksi total when detail is saved/deleted
        static::saved(function ($detail) {
            $detail->transaksiBeli->calculateTotal();
        });

        static::deleted(function ($detail) {
            // Kurangi stok bahan saat detail dihapus
            $detail->removeStockFromBahan();
            $detail->transaksiBeli->calculateTotal();
        });
    }

    // Method untuk menambah stok bahan
    public function addStockToBahan()
    {
        $bahan = $this->bahan;
        if ($bahan) {
            $bahan->increment('stok', $this->jumlah_beli);
            
            // Update harga per satuan bahan dengan harga terbaru
            $bahan->update(['harga_per_satuan' => $this->harga_satuan]);
            
            // Update status menu yang menggunakan bahan ini
            foreach ($bahan->menus as $menu) {
                $menu->updateStatus();
            }
        }
    }

    // Method untuk mengurangi stok bahan (saat transaksi dibatalkan)
    public function removeStockFromBahan()
    {
        $bahan = $this->bahan;
        if ($bahan) {
            $bahan->decrement('stok', $this->jumlah_beli);
            
            // Update status menu yang menggunakan bahan ini
            foreach ($bahan->menus as $menu) {
                $menu->updateStatus();
            }
        }
    }
}