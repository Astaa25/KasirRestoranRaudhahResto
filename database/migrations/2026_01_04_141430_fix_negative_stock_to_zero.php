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
        // Update all negative stock to 0
        DB::table('bahans')
            ->where('stok', '<', 0)
            ->update(['stok' => 0]);
            
        // Add check constraint to prevent negative stock in future
        DB::statement('ALTER TABLE bahans ADD CONSTRAINT check_stok_non_negative CHECK (stok >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove check constraint
        DB::statement('ALTER TABLE bahans DROP CONSTRAINT IF EXISTS check_stok_non_negative');
    }
};