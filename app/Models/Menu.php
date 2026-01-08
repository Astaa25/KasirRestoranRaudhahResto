<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id_menu';
    protected $fillable = [
        'id_kategori',
        'nama_menu',
        'harga',
        'status'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMenu::class, 'id_kategori');
    }

    public function bahans()
    {
        return $this->belongsToMany(Bahan::class, 'menu_bahan', 'id_menu', 'id_bahan')
                    ->withPivot('jumlah_dibutuhkan')
                    ->withTimestamps();
    }

    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class, 'id_menu');
    }

    // Check if menu can be made based on bahan stock
    public function canBeMade($quantity = 1)
    {
        foreach ($this->bahans as $bahan) {
            $needed = $bahan->pivot->jumlah_dibutuhkan * $quantity;
            if ($bahan->stok < $needed) {
                return false;
            }
        }
        return true;
    }

    // Check if menu can be made and return missing ingredients
    public function checkAvailability($quantity = 1)
    {
        $missingIngredients = [];
        
        foreach ($this->bahans as $bahan) {
            $needed = $bahan->pivot->jumlah_dibutuhkan * $quantity;
            if ($bahan->stok < $needed) {
                $missingIngredients[] = [
                    'bahan' => $bahan->nama_bahan,
                    'needed' => $needed,
                    'available' => $bahan->stok,
                    'shortage' => $needed - $bahan->stok
                ];
            }
        }
        
        return [
            'can_make' => empty($missingIngredients),
            'missing_ingredients' => $missingIngredients
        ];
    }

    // Get menu status based on bahan availability
    public function getStatus()
    {
        // Load bahans with fresh data
        $this->load('bahans');
        
        // Check if menu can be made (any bahan is out of stock)
        foreach ($this->bahans as $bahan) {
            $needed = $bahan->pivot->jumlah_dibutuhkan;
            if ($bahan->stok < $needed) {
                return 'tidak_tersedia';
            }
        }
        
        // Check if menu can make less than 5 portions (limited stock)
        $maxPortions = $this->getMaxQuantity();
        if ($maxPortions < 5 && $maxPortions > 0) {
            return 'terbatas';
        }
        
        return 'tersedia';
    }

    // Get status text
    public function getStatusText()
    {
        switch ($this->getStatus()) {
            case 'tidak_tersedia':
                return 'Tidak Tersedia';
            case 'terbatas':
                return 'Terbatas';
            default:
                return 'Tersedia';
        }
    }

    // Get status color for UI
    public function getStatusColor()
    {
        switch ($this->getStatus()) {
            case 'tidak_tersedia':
                return 'bg-red-100 text-red-800';
            case 'terbatas':
                return 'bg-yellow-100 text-yellow-800';
            default:
                return 'bg-green-100 text-green-800';
        }
    }

    // Update status based on bahan availability
    public function updateStatus()
    {
        $this->status = $this->getStatus();
        $this->save();
    }

    // Calculate maximum quantity that can be made
    public function getMaxQuantity()
    {
        $maxQuantity = PHP_INT_MAX;
        
        foreach ($this->bahans as $bahan) {
            $possible = floor($bahan->stok / $bahan->pivot->jumlah_dibutuhkan);
            $maxQuantity = min($maxQuantity, $possible);
        }
        
        return $maxQuantity === PHP_INT_MAX ? 0 : $maxQuantity;
    }
    
    // Get maximum portions that can be made (alias for getMaxQuantity)
    public function getMaxPortions()
    {
        return $this->getMaxQuantity();
    }

    // Reduce bahan stock when menu is sold
    public function reduceBahanStock($quantity = 1)
    {
        foreach ($this->bahans as $bahan) {
            $needed = $bahan->pivot->jumlah_dibutuhkan * $quantity;
            
            // Calculate new stock, ensure it doesn't go below 0
            $currentStock = $bahan->stok;
            $newStock = max(0, $currentStock - $needed);
            
            // Update stock
            $bahan->update(['stok' => $newStock]);
            
            // Log if stock went to 0
            if ($newStock == 0 && $currentStock > 0) {
                \Log::info("Bahan {$bahan->nama_bahan} habis setelah pembuatan menu {$this->nama_menu}");
            }
        }
    }
}
