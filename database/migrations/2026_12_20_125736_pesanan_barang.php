<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TRANSAKSI — header pesanan sewa/beli barang
        Schema::create('pesanan_barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->date('tanggal_pesanan')->nullable();
            $table->string('kode_pengguna', 30);
            $table->string('kode_gor', 30);
            $table->decimal('total_harga', 12, 2);
            $table->enum('status', ['pending', 'ready', 'completed', 'cancelled'])->default('pending');
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->timestamps();

            $table->foreign('kode_pengguna')->references('kode')->on('pengguna')->cascadeOnUpdate();
            $table->foreign('kode_gor')->references('kode')->on('gor')->cascadeOnUpdate();
            $table->index(['kode_pengguna', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_barang');
    }
};
