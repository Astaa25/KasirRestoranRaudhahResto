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
        Schema::create('transaksi_details', function (Blueprint $table) {
            $table->id('id_transaksi_detail');
            $table->foreignId('id_transaksi')->constrained('transaksis','id_transaksi')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('id_menu')->constrained('menus','id_menu')->onDelete('restrict')->onUpdate('cascade');
            $table->integer('jumlah');
            $table->integer('harga_satuan');
            $table->integer('sub_total');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksi_details');
    }
};
