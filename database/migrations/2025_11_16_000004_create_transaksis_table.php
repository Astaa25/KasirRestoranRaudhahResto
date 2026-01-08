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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_karyawan')->constrained('karyawans','id_karyawan')->onDelete('restrict')->onUpdate('cascade');
            $table->date('tanggal_transaksi');
            $table->integer('total_harga');
            $table->enum('metode_bayar', ['Cash','Transfer','QRIS']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksis');
    }
};
