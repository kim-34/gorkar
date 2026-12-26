<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_acara', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_pendaftaran', 30);
            $table->unsignedSmallInteger('urutan');
            $table->string('nama_peserta', 100);
            $table->string('status', 20)->default('aktif')->after('nama_peserta');
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->string('izin_belum_lunas_oleh', 30)->nullable();
            $table->timestamp('izin_belum_lunas_pada')->nullable();
            $table->text('catatan_izin_belum_lunas')->nullable();
            $table->string('useri', 30)->nullable();
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();


            $table->index(['kode_pendaftaran', 'status']);
            $table->foreign('kode_pendaftaran')->references('kode')->on('pendaftaran_acara')->cascadeOnUpdate();
            $table->unique(['kode_pendaftaran', 'urutan']);
            $table->unique(['kode_pendaftaran', 'kode'], 'peserta_pendaftaran_kode_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_acara');
    }
};
