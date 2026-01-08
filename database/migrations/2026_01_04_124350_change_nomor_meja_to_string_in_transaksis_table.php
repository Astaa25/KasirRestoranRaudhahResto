<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update any null values to '0'
        DB::statement("UPDATE transaksis SET nomor_meja = '0' WHERE nomor_meja IS NULL");
        
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('nomor_meja', 50)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->integer('nomor_meja')->nullable()->change();
        });
    }
};
