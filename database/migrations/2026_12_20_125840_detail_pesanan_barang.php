<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TRANSAKSI — detail item pesanan sewa/beli
        Schema::create('detail_pesanan_barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_pesanan_barang', 30);
            $table->string('kode_barang_sewa', 30)->nullable();
            $table->string('kode_varian_barang_sewa', 30)->nullable();
            $table->enum('jenis_transaksi', ['rent', 'purchase']);
            $table->string('nama_barang', 200);                 // disalin, agar riwayat tidak berubah
            $table->decimal('harga_satuan', 12, 2);             // disalin
            $table->string('ref_msatbrg',20)->nullable();
            $table->unsignedInteger('jumlah');
            $table->decimal('subtotal', 12, 2);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->timestamps();

            $table->foreign('kode_pesanan_barang')->references('kode')->on('pesanan_barang')->cascadeOnUpdate();
            // $table->foreign('kode_barang_sewa')->references('kode')->on('barang_sewa')->nullOnUpdate();
            // $table->foreign('kode_varian_barang_sewa')->references('kode')->on('varian_barang_sewa')->nullOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan_barang');
    }
};
