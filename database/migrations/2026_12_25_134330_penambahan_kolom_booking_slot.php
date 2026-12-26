<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slot_pemesanan', function (Blueprint $table) {
            $table->string('kode_pemesanan', 30)->nullable()->change();
            $table->string('kode_jadwal_mabar', 30)->nullable();
            $table->foreign('kode_jadwal_mabar')->references('kode')->on('jadwal_mabar')->cascadeOnUpdate();
            $table->index('kode_jadwal_mabar');
        });
    }

    public function down(): void
    {
        DB::table('slot_pemesanan')->whereNotNull('kode_jadwal_mabar')->delete();

        Schema::table('slot_pemesanan', function (Blueprint $table) {
            $table->dropForeign(['kode_jadwal_mabar']);
            $table->dropIndex(['kode_jadwal_mabar']);
            $table->dropColumn('kode_jadwal_mabar');
            $table->string('kode_pemesanan', 30)->nullable(false)->change();
        });
    }
};
