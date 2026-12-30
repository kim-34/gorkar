<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_dinventoryd', function (Blueprint $table) {
            $table->id(); // serial4 auto-increment primary key
            $table->date('tgl');
            $table->string('ref_mmtransaksi', 50)->nullable();
            $table->string('kodetrans', 50)->nullable();
            $table->string('ref_mbarang', 50);
            $table->decimal('jumlah', 18, 4); // sesuaikan presisi jika perlu
            $table->string('ref_mmgudang', 50);
            $table->smallInteger('simbol'); // int2 NOT NULL
            $table->string('ket', 255)->nullable();
            $table->string('ketm', 255)->nullable();
            $table->string('ref_magen', 50);

            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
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

            $table->foreign('ref_mmtransaksi')
                ->references('kode')
                ->on('m_mtransaksi')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_dinventoryd');
    }
};
