<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('transaksi_belis', function (Blueprint $table) {
            $table->id('id_transaksi_beli');
            $table->string('nomor_transaksi')->unique(); // TB-2026-001
            $table->foreignId('id_supplier')->constrained('suppliers', 'id_supplier')->onDelete('restrict');
            $table->foreignId('id_karyawan')->constrained('karyawans', 'id_karyawan')->onDelete('restrict');
            $table->date('tanggal_beli');
            $table->decimal('total_harga', 15, 2);
            $table->enum('metode_bayar', ['Cash', 'Transfer', 'Hutang'])->default('Cash');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('transaksi_belis');
    }
};