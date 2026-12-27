<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_mabar', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_acara', 30);
            $table->string('kode_lapangan', 30);
            $table->date('tanggal_acara');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->enum('status', ['active', 'cancelled'])->default('active');
            $table->string('useri', 30)->nullable();
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();

            $table->foreign('kode_acara')->references('kode')->on('acara')->restrictOnDelete();
            $table->foreign('kode_lapangan')->references('kode')->on('lapangan')->restrictOnDelete();
            $table->index(['kode_acara', 'status']);
            $table->index(['kode_lapangan', 'tanggal_acara', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_mabar');
    }
};
