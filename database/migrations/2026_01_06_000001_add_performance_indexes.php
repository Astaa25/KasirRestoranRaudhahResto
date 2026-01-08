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
        // Add indexes for better query performance
        Schema::table('transaksis', function (Blueprint $table) {
            $table->index(['tanggal_transaksi', 'status_pembayaran']);
            $table->index('nomor_meja');
            $table->index('id_karyawan');
        });

        Schema::table('transaksi_details', function (Blueprint $table) {
            $table->index('id_transaksi');
            $table->index('id_menu');
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->index('id_kategori');
            $table->index('status');
        });

        Schema::table('bahans', function (Blueprint $table) {
            $table->index('id_supplier');
            $table->index(['stok', 'stok_minimum']); // For low stock queries
        });

        Schema::table('menu_bahan', function (Blueprint $table) {
            $table->index('id_menu');
            $table->index('id_bahan');
        });

        Schema::table('transaksi_belis', function (Blueprint $table) {
            $table->index(['tanggal_beli', 'metode_bayar']);
            $table->index('id_supplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropIndex(['tanggal_transaksi', 'status_pembayaran']);
            $table->dropIndex(['nomor_meja']);
            $table->dropIndex(['id_karyawan']);
        });

        Schema::table('transaksi_details', function (Blueprint $table) {
            $table->dropIndex(['id_transaksi']);
            $table->dropIndex(['id_menu']);
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->dropIndex(['id_kategori']);
            $table->dropIndex(['status']);
        });

        Schema::table('bahans', function (Blueprint $table) {
            $table->dropIndex(['id_supplier']);
            $table->dropIndex(['stok', 'stok_minimum']);
        });

        Schema::table('menu_bahan', function (Blueprint $table) {
            $table->dropIndex(['id_menu']);
            $table->dropIndex(['id_bahan']);
        });

        Schema::table('transaksi_belis', function (Blueprint $table) {
            $table->dropIndex(['tanggal_beli', 'metode_bayar']);
            $table->dropIndex(['id_supplier']);
        });
    }
};