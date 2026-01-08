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
        Schema::create('transaksi_beli_details', function (Blueprint $table) {
            $table->id('id_detail_beli');
            $table->foreignId('id_transaksi_beli')->constrained('transaksi_belis', 'id_transaksi_beli')->onDelete('cascade');
            $table->foreignId('id_bahan')->constrained('bahans', 'id_bahan')->onDelete('restrict');
            $table->decimal('jumlah_beli', 10, 3); // jumlah yang dibeli
            $table->decimal('harga_satuan', 10, 2); // harga per satuan
            $table->decimal('sub_total', 15, 2); // jumlah_beli * harga_satuan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('transaksi_beli_details');
    }
};