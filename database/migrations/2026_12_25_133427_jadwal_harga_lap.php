<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — harga khusus peak hour / akhir pekan
        Schema::create('jadwal_harga_lapangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_lapangan', 30);
            $table->enum('jenis_hari', ['weekday', 'weekend', 'holiday']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->decimal('harga_per_jam', 12, 2);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();

            $table->foreign('kode_lapangan')->references('kode')->on('lapangan')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_harga_lapangan');
    }
};
