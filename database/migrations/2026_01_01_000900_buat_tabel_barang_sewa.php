<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — barang sewa/beli
        Schema::create('barang_sewa', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_gor', 30);
            $table->string('kode_olahraga', 30)->nullable();
            $table->string('nama', 150);
            $table->string('satuan', 50)->nullable();
            $table->decimal('harga_sewa', 12, 2)->nullable();
            $table->decimal('harga_beli', 12, 2)->nullable();      // null = tidak dijual putus
            $table->unsignedInteger('stok')->default(0);
            $table->boolean('punya_varian')->default(false);
            $table->boolean('aktif')->default(true);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->boolean('void')->default(false);    // kode pengguna/admin yang terakhir mengubah data
            $table->boolean('validasi')->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->timestamps();
            $table->foreign('kode_gor')->references('kode')->on('gor')->cascadeOnUpdate();
            $table->foreign('kode_olahraga')->references('kode')->on('olahraga')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_sewa');
    }
};
