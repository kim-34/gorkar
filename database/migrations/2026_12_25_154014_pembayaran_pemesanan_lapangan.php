<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran_pemesanan_lapangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_pemesanan', 30);
            $table->string('tahap_pembayaran', 20);
            $table->string('ref_cara_bayar', 30);
            $table->string('penyedia_pembayaran', 50)->nullable();
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', ['pending', 'paid', 'failed', 'expired', 'cancelled'])->default('pending');
            $table->string('referensi_penyedia', 150)->nullable()->unique();
            $table->text('url_pembayaran')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->string('useri', 30)->nullable();
            $table->string('user', 30)->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diubah_pada')->nullable();

            $table->foreign('kode_pemesanan')
                ->references('kode')
                ->on('pemesanan_lapangan')
                ->restrictOnDelete();
            $table->foreign('ref_cara_bayar')
                ->references('kode')
                ->on('cara_bayar')
                ->restrictOnDelete();
            $table->index(['kode_pemesanan', 'status', 'tahap_pembayaran'], 'pembayaran_booking_status_tahap_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_pemesanan_lapangan');
    }
};
