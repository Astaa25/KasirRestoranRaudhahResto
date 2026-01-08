<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This migration was duplicated - the actual column is added in 2026_01_04_114834
        // Check if column doesn't exist before adding
        if (!Schema::hasColumn('transaksis', 'status_pembayaran')) {
            Schema::table('transaksis', function (Blueprint $table) {
                $table->enum('status_pembayaran', ['belum_bayar', 'sudah_bayar'])->default('belum_bayar')->after('nomor_meja');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('transaksis', 'status_pembayaran')) {
                $table->dropColumn('status_pembayaran');
            }
        });
    }
};
