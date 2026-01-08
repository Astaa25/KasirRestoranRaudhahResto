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
        // Drop existing bahans table
        Schema::dropIfExists('bahans');
        
        // Create new bahans table (master data bahan)
        Schema::create('bahans', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->foreignId('id_supplier')->constrained('suppliers','id_supplier')->onDelete('restrict')->onUpdate('cascade');
            $table->string('nama_bahan');
            $table->integer('stok')->default(0); // stok tersedia
            $table->integer('stok_minimum')->default(10); // minimum stok
            $table->string('satuan');
            $table->decimal('harga_per_satuan', 10, 2)->default(0);
            $table->timestamps();
        });

        // Create pivot table for menu-bahan relationship
        Schema::create('menu_bahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_menu')->constrained('menus','id_menu')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('id_bahan')->constrained('bahans','id_bahan')->onDelete('cascade')->onUpdate('cascade');
            $table->decimal('jumlah_dibutuhkan', 8, 3); // jumlah bahan yang dibutuhkan untuk 1 porsi menu
            $table->timestamps();
            
            $table->unique(['id_menu', 'id_bahan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('menu_bahan');
        Schema::dropIfExists('bahans');
        
        // Recreate old bahans table
        Schema::create('bahans', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->foreignId('id_supplier')->constrained('suppliers','id_supplier')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('id_menu')->constrained('menus','id_menu')->onDelete('cascade')->onUpdate('cascade');
            $table->string('nama_bahan');
            $table->integer('jumlah');
            $table->string('satuan');
            $table->timestamps();
        });
    }
};