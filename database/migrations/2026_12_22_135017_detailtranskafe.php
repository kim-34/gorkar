<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TRANSAKSI — detail item pesanan café
        Schema::create('detail_pesanan_kafe', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_pesanan_kafe', 30);
            $table->string('kode_menu_kafe', 30)->nullable();
            $table->string('nama_menu', 200);                   // disalin
            $table->decimal('harga_satuan', 12, 2);             // disalin
            $table->unsignedInteger('jumlah');
            $table->decimal('subtotal', 12, 2);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->timestamps();

            $table->foreign('kode_pesanan_kafe')->references('kode')->on('pesanan_kafe')->cascadeOnUpdate();
            $table->foreign('kode_menu_kafe')->references('kode')->on('menu_kafe')->nullOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan_kafe');
    }
};
