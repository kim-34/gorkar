<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_acara', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_acara', 30);
            $table->string('kode_pengguna', 30);
            $table->enum('skema_pembayaran', ['grup', 'per_orang'])->nullable();
            $table->decimal('persentase_skema', 5, 2)->nullable();
            $table->decimal('nominal_awal', 12, 2)->nullable();
            $table->string('metode_pembayaran', 20)->nullable();
            $table->string('ref_skema_pelunasan', 30)->nullable();
            $table->decimal('tarif_per_orang', 12, 2);
            $table->decimal('total_tagihan', 12, 2);
            $table->enum('status', ['aktif', 'dibatalkan'])->default('aktif');
            $table->timestamp('batas_pembayaran_pada')->nullable();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->string('useri', 30)->nullable();
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();


            $table->foreign('kode_acara')->references('kode')->on('acara')->restrictOnDelete();
            $table->foreign('kode_pengguna')->references('kode')->on('pengguna')->restrictOnDelete();
            $table->index(['kode_pengguna', 'status']);
            $table->index(['kode_acara', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_acara');
    }
};
