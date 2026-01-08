<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table = 'bahans';
    protected $primaryKey = 'id_bahan';
    protected $fillable = [
        'id_supplier',
        'nama_bahan',
        'stok',
        'stok_minimum',
        'satuan',
        'harga_per_satuan'
    ];

    protected $casts = [
        'harga_per_satuan' => 'decimal:2',
        'stok' => 'decimal:3',
        'stok_minimum' => 'decimal:3'
    ];

    // Boot method to add model events
    protected static function boot()
    {
        parent::boot();
        
        // Ensure stock never goes below 0 when saving
        static::saving(function ($bahan) {
            if ($bahan->stok < 0) {
                $bahan->stok = 0;
            }
        });
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_bahan', 'id_bahan', 'id_menu')
                    ->withPivot('jumlah_dibutuhkan')
                    ->withTimestamps();
    }

    // Check if bahan is low stock
    public function isLowStock()
    {
        return $this->stok <= $this->stok_minimum;
    }

    // Check if bahan is out of stock
    public function isOutOfStock()
    {
        return $this->stok <= 0;
    }

    // Get status color for UI
    public function getStatusColor()
    {
        if ($this->isOutOfStock()) {
            return 'danger';
        } elseif ($this->isLowStock()) {
            return 'warning';
        }
        return 'success';
    }

    // Get status text
    public function getStatusText()
    {
        if ($this->isOutOfStock()) {
            return 'Habis';
        } elseif ($this->isLowStock()) {
            return 'Stok Menipis';
        }
        return 'Tersedia';
    }



    // Format stok dengan koma
    public function getFormattedStok()
    {
        return number_format($this->stok, 3, ',', '.');
    }

    // Format stok minimum dengan koma
    public function getFormattedStokMinimum()
    {
        return number_format($this->stok_minimum, 3, ',', '.');
    }
}
