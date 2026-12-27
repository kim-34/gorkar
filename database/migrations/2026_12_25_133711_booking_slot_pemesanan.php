<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TRANSAKSI — detail jam yang dibooking
        Schema::create('slot_pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_pemesanan', 30);
            $table->string('kode_lapangan', 30);
            $table->date('tanggal_pemesanan');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();

            $table->foreign('kode_pemesanan')->references('kode')->on('pemesanan_lapangan')->cascadeOnDelete();
            $table->foreign('kode_lapangan')->references('kode')->on('lapangan')->cascadeOnDelete();
            // KUNCI ANTI-BENTROK: satu slot hanya boleh dipakai satu booking aktif.
            // Saat booking dibatalkan, baris slot-nya dihapus agar jam itu bebas lagi.
            $table->unique(['kode_lapangan', 'tanggal_pemesanan', 'jam_mulai'], 'uniq_slot_lapangan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slot_pemesanan');
    }
};
