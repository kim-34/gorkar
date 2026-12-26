<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_pendaftaran_acara', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_pendaftaran', 30);
            $table->string('kode_peserta', 30)->nullable();
            $table->string('ref_cara_bayar', 30)->nullable();
            $table->string('tahap_pembayaran', 20)->nullable();
            $table->enum('metode_pembayaran', ['qris', 'tunai'])->nullable();
            $table->string('penyedia_pembayaran', 50)->nullable();
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', ['pending', 'paid', 'failed', 'expired', 'cancelled', 'refunded'])->default('pending');
            $table->string('referensi_penyedia', 150)->nullable()->unique();
            $table->text('url_pembayaran')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->string('diterima_oleh', 30)->nullable();
            $table->string('useri', 30)->nullable();
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();

            $table->foreign('kode_pendaftaran')->references('kode')->on('pendaftaran_acara')->restrictOnDelete();
            $table->foreign(
                ['kode_pendaftaran', 'kode_peserta'],
                'pembayaran_peserta_pendaftaran_fk'
            )->references(['kode_pendaftaran', 'kode'])->on('peserta_acara')->restrictOnDelete();
            $table->foreign('diterima_oleh')->references('kode')->on('admin')->nullOnUpdate();
            $table->index(['kode_peserta', 'status']);
            $table->foreign('ref_cara_bayar')
                ->references('kode')
                ->on('cara_bayar')
                ->restrictOnDelete();
            $table->index(
                ['kode_pendaftaran', 'status', 'tahap_pembayaran'],
                'pembayaran_pendaftaran_status_tahap_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_pendaftaran_acara');
    }
};
