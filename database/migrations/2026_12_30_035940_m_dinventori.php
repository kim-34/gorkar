<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_dinventory', function (Blueprint $table) {
            $table->id();
            $table->date('tgl')->nullable();
            $table->string('ref_mbarang', 50)->nullable();
            $table->decimal('jumlah', 18, 4)->nullable(); // sesuaikan presisi jika perlu
            $table->string('ref_mmgudang', 50)->nullable();
            $table->string('ref_magen', 50)->nullable();
            $table->dateTime('datei')->useCurrent();
            $table->dateTime('dateu')->nullable();

            $table->foreign('ref_magen')
                ->references('kode') // ganti sesuai nama kolom pada unique key magen_kode_key
                ->on('magen')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('ref_mbarang')
                ->references('kode') // ganti sesuai nama kolom pada unique key mbarang_kode_key
                ->on('mbarang')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('ref_mmgudang')
                ->references('kode') // ganti sesuai nama kolom pada unique key m_mgudang_kode_key
                ->on('m_mgudang')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_dinventory');
    }
};
