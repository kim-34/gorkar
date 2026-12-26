<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TRANSAKSI — header booking lapangan (kode = kode booking)
        Schema::create('pemesanan_lapangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_pengguna', 30);
            $table->string('kode_gor', 30);
            $table->string('kode_lapangan', 30);
            $table->date('tanggal_pemesanan');
            $table->string('nama_pemesan', 100);
            $table->decimal('harga_per_jam', 12, 2);          // disalin saat booking
            $table->unsignedInteger('total_jam')->default(1);
            $table->decimal('total_harga', 12, 2);
            $table->string('ref_skema_pelunasan', 30)->nullable()->after('total_harga');
            $table->decimal('persentase_skema', 5, 2)->nullable();
            $table->decimal('nominal_awal', 12, 2)->nullable();
            $table->timestamp('batas_pembayaran_pada')->nullable();
            $table->enum('status', ['pending_payment', 'confirmed', 'completed', 'cancelled'])->default('pending_payment');
            $table->string('divalidasi_oleh', 30)->nullable();
            $table->timestamp('divalidasi_pada')->nullable();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();

            $table->foreign('kode_pengguna')->references('kode')->on('pengguna')->cascadeOnDelete();
            $table->foreign('kode_gor')->references('kode')->on('gor')->cascadeOnDelete();
            $table->foreign('kode_lapangan')->references('kode')->on('lapangan')->cascadeOnDelete();
            $table->foreign('divalidasi_oleh')->references('kode')->on('admin')->nullOnDelete();
            $table->foreign('ref_skema_pelunasan')->references('kode')->on('skema_pelunasan')->restrictOnDelete();
            $table->index(['kode_pengguna', 'status']);
            $table->index(['kode_lapangan', 'tanggal_pemesanan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_lapangan');
    }
};
