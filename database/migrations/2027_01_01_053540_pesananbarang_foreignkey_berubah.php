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
        Schema::table('detail_pesanan_barang',function(Blueprint $table){
            $table->foreign('kode_barang_sewa')
            ->references('kode')
            ->on('mbarang')
            ->cascadeOnUpdate()->restrictOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_pesanan_barang',function(Blueprint $table){


            $table->foreign('kode_barang_sewa')
            ->references('kode')
            ->on('mbarang')
            ->cascadeOnUpdate()->restrictOnDelete();
        });
    }
};
