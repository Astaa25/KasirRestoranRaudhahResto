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
        Schema::table('bahans', function (Blueprint $table) {
            // Change stok from integer to decimal(10,3) for 3 decimal places
            $table->decimal('stok', 10, 3)->default(0)->change();
            $table->decimal('stok_minimum', 10, 3)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('bahans', function (Blueprint $table) {
            // Revert back to integer
            $table->integer('stok')->default(0)->change();
            $table->integer('stok_minimum')->default(0)->change();
        });
    }
};