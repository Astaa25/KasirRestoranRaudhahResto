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
        Schema::create('kas', function (Blueprint $table) {
            $table->id('id_kas');
            $table->string('nama_kas')->default('Kas Utama');
            $table->decimal('saldo', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Insert default kas
        DB::table('kas')->insert([
            'nama_kas' => 'Kas Utama Raudhah Resto',
            'saldo' => 10000000, // Saldo awal 10 juta
            'keterangan' => 'Kas utama untuk operasional restoran',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('kas');
    }
};