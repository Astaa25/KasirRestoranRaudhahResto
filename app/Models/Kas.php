<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kas extends Model
{
    protected $table = 'kas';
    protected $primaryKey = 'id_kas';
    
    protected $fillable = [
        'nama_kas',
        'saldo',
        'keterangan'
    ];

    protected $casts = [
        'saldo' => 'decimal:2'
    ];

    // Get formatted saldo
    public function getFormattedSaldo()
    {
        return 'Rp ' . number_format($this->saldo, 0, ',', '.');
    }

    // Get real-time calculated saldo based on actual transactions
    public function getCalculatedSaldo()
    {
        $totalPendapatan = \App\Models\Transaksi::where('status_pembayaran', 'sudah_bayar')->sum('total_harga');
        $totalPengeluaran = \App\Models\TransaksiBeli::where('metode_bayar', '!=', 'Hutang')->sum('total_harga');
        return $totalPendapatan - $totalPengeluaran;
    }

    // Get formatted calculated saldo
    public function getFormattedCalculatedSaldo()
    {
        return 'Rp ' . number_format($this->getCalculatedSaldo(), 0, ',', '.');
    }

    // Update saldo to match calculated saldo
    public function syncSaldo()
    {
        $calculatedSaldo = $this->getCalculatedSaldo();
        $this->update(['saldo' => $calculatedSaldo]);
        return $calculatedSaldo;
    }

    // Check if sufficient balance
    public function hasSufficientBalance($amount)
    {
        return $this->saldo >= $amount;
    }

    // Add income (from sales)
    public function addIncome($amount, $description = null)
    {
        $this->increment('saldo', $amount);
        
        // Log the transaction if needed
        // KasLog::create([...]);
    }

    // Subtract expense (from purchases)
    public function subtractExpense($amount, $description = null)
    {
        if ($this->hasSufficientBalance($amount)) {
            $this->decrement('saldo', $amount);
            return true;
        }
        return false;
    }
}