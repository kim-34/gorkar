<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan_lapangan', function (Blueprint $table) {
            $table->decimal('subtotal_harga', 12, 2)->nullable();
            $table->decimal('nominal_diskon', 12, 2)->default(0);
            $table->string('ref_diskon', 30)->nullable();
            $table->foreign('ref_diskon')->references('kode')->on('m_diskon')->restrictOnDelete();
        });

        DB::table('pemesanan_lapangan')->update([
            'subtotal_harga' => DB::raw('total_harga'),
        ]);

        Schema::create('penggunaan_diskon', function (Blueprint $table) {
            $table->id();
            $table->string('kode_diskon', 30);
            $table->string('kode_pengguna', 30);
            $table->string('kode_pemesanan', 30)->unique();
            $table->decimal('nominal_potongan', 12, 2);
            $table->string('status', 20)->default('dipakai');
            $table->string('useri', 30)->nullable();
            $table->string('useru', 30)->nullable();
            $table->timestamps();

            $table->foreign('kode_diskon')->references('kode')->on('m_diskon')->restrictOnDelete();
            $table->foreign('kode_pengguna')->references('kode')->on('pengguna')->restrictOnDelete();
            $table->foreign('kode_pemesanan')->references('kode')->on('pemesanan_lapangan')->restrictOnDelete();
            $table->index(['kode_diskon', 'status']);
            $table->index(['kode_pengguna', 'kode_diskon', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_diskon');

        Schema::table('pemesanan_lapangan', function (Blueprint $table) {
            $table->dropForeign(['ref_diskon']);
            $table->dropColumn(['subtotal_harga', 'nominal_diskon', 'ref_diskon']);
        });
    }
};
