<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — varian kategori barang (Dewasa / Anak-anak)
        Schema::create('varian_barang_sewa', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_barang_sewa', 30);
            $table->string('nama_varian', 50);
            $table->decimal('harga_sewa', 12, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->timestamps();

            $table->foreign('kode_barang_sewa')->references('kode')->on('barang_sewa')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_barang_sewa');
    }
};
