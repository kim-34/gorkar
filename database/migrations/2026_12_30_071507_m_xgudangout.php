<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_xgudangout', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('ket', 255)->nullable();
            $table->date('tgl')->nullable();
            $table->string('ref_mmtransaksi', 50)->nullable();
            $table->boolean('void')->nullable()->default(false);
            $table->string('ref_karyawan', 50)->nullable();
            $table->string('ref_gudangfrom', 50)->nullable();
            $table->string('ref_gudangfor', 50)->nullable();
            $table->string('ref_magen', 50)->nullable();
            $table->boolean('validasi')->nullable()->default(false);
            $table->date('tglvoid')->nullable();
            $table->string('kodetrans', 50)->nullable();
            $table->string('ref_trxin', 50)->nullable();
            $table->string('kodetrxin', 50)->nullable();
            $table->smallInteger('tujuan')->nullable(); // int2
            $table->integer('ref_jadwalprodd')->nullable(); // int4
            $table->date('tglvalid')->nullable();
            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            $table->timestamps();

            $table->foreign('ref_gudangfor')
                ->references('kode') // sesuaikan dengan kolom pada unique key m_mgudang_kode_key
                ->on('m_mgudang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('ref_gudangfrom',)
                ->references('kode') // sesuaikan dengan kolom pada unique key m_mgudang_kode_key
                ->on('m_mgudang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // $table->foreign('ref_jadwalprodd')
            //     ->references('id') // sesuaikan dengan primary key xjadwalprodd_pkey
            //     ->on('xjadwalprodd')
            //     ->cascadeOnUpdate()
            //     ->restrictOnDelete();

            $table->foreign('ref_karyawan')
                ->references('nik') // sesuaikan dengan kolom pada unique key mkaryawan_nik_key
                ->on('mkaryawan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('ref_magen')
                ->references('kode') // sesuaikan dengan kolom pada unique key magen_kode_key
                ->on('magen')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('ref_mmtransaksi')
                ->references('kode') // sesuaikan dengan kolom pada unique key m_mtransaksi_kode_key
                ->on('m_mtransaksi')
                ->restrictOnUpdate()
                ->restrictOnDelete();

            $table->foreign('ref_trxin')
                ->references('kode') // sesuaikan dengan kolom pada unique key m_mtransaksi_kode_key
                ->on('m_mtransaksi')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_xgudangout');
    }
};
