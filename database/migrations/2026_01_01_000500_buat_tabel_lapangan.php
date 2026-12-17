<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — lapangan/meja per GOR
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_gor', 30);
            $table->string('kode_olahraga', 30);
            $table->string('nama', 100);
            $table->string('jenis_lapangan', 100)->nullable();
            $table->string('kapasitas', 50)->nullable();
            $table->decimal('harga_per_jam', 12, 2);
            $table->time('jam_buka')->default('06:00:00');
            $table->time('jam_tutup')->default('23:00:00');
            $table->boolean('aktif')->default(true);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();
            $table->boolean('validasi')->nullable();
            $table->boolean('void')->default(false);
            $table->timestamps();

            $table->foreign('kode_gor')->references('kode')->on('gor')->cascadeOnUpdateDelete();
            $table->foreign('kode_olahraga')->references('kode')->on('olahraga')->cascadeOnUpdate();
            $table->index(['kode_gor', 'kode_olahraga']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};
