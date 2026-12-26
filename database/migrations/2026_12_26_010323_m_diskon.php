<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_diskon', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 100);
            $table->text('deskripsi')->nullable();
            $table->string('jenis_potongan', 20);
            $table->decimal('nilai', 12, 2);
            $table->decimal('maksimal_potongan', 12, 2)->nullable();
            $table->decimal('minimum_transaksi', 12, 2)->default(0);
            $table->string('berlaku_untuk', 30);
            $table->string('kode_gor', 30)->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->time('waktu_mulai')->nullable();
            $table->date('tanggal_berakhir')->nullable();
            $table->time('waktu_berakhir')->nullable();
            $table->unsignedInteger('kuota_total')->nullable();
            $table->unsignedInteger('kuota_per_pengguna')->nullable();
            $table->boolean('aktif')->default(false);
            $table->boolean('validasi')->default(false);
            $table->string('validated', 30)->nullable();
            $table->timestamp('tglvalidasi')->nullable();
            $table->string('useri', 30)->nullable();
            $table->string('useru', 30)->nullable();
            $table->timestamps();

            $table->foreign('kode_gor')->references('kode')->on('gor')->restrictOnDelete();
            $table->foreign('validated')->references('kode')->on('admin')->nullOnDelete();
            $table->index(['aktif', 'validasi', 'berlaku_untuk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_diskon');
    }
};
