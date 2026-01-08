<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    protected $table = 'transaksi_details';
    protected $primaryKey = 'id_transaksi_detail';
    
    protected $fillable = [
        'id_transaksi',
        'id_menu',
        'jumlah',
        'harga_satuan',
        'sub_total'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu');
    }

    // Event listeners untuk memotong stok bahan saat transaksi dibuat
    protected static function boot()
    {
        parent::boot();

        // Saat transaksi detail dibuat, potong stok bahan
        static::created(function ($transaksiDetail) {
            $transaksiDetail->reduceIngredientStock();
        });

        // Saat transaksi detail dihapus, kembalikan stok bahan
        static::deleted(function ($transaksiDetail) {
            $transaksiDetail->restoreIngredientStock();
        });

        // Saat jumlah transaksi detail diupdate, sesuaikan stok bahan
        static::updated(function ($transaksiDetail) {
            if ($transaksiDetail->isDirty('jumlah')) {
                $oldQuantity = $transaksiDetail->getOriginal('jumlah');
                $newQuantity = $transaksiDetail->jumlah;
                $difference = $newQuantity - $oldQuantity;
                
                if ($difference > 0) {
                    // Jika jumlah bertambah, potong stok lebih banyak
                    $transaksiDetail->reduceIngredientStock($difference);
                } else {
                    // Jika jumlah berkurang, kembalikan sebagian stok
                    $transaksiDetail->restoreIngredientStock(abs($difference));
                }
            }
        });
    }

    // Method untuk memotong stok bahan berdasarkan menu yang dipesan
    public function reduceIngredientStock($quantity = null)
    {
        $quantity = $quantity ?? $this->jumlah;
        $menu = $this->menu()->with('bahans')->first();
        
        if ($menu) {
            foreach ($menu->bahans as $bahan) {
                $neededAmount = $bahan->pivot->jumlah_dibutuhkan * $quantity;
                $bahan->decrement('stok', $neededAmount);
            }
            
            // Update status menu setelah stok berubah
            $menu->updateStatus();
        }
    }

    // Method untuk mengembalikan stok bahan (jika transaksi dibatalkan)
    public function restoreIngredientStock($quantity = null)
    {
        $quantity = $quantity ?? $this->jumlah;
        $menu = $this->menu()->with('bahans')->first();
        
        if ($menu) {
            foreach ($menu->bahans as $bahan) {
                $returnAmount = $bahan->pivot->jumlah_dibutuhkan * $quantity;
                $bahan->increment('stok', $returnAmount);
            }
            
            // Update status menu setelah stok berubah
            $menu->updateStatus();
        }
    }
}
