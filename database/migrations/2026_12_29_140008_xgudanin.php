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
        Schema::create('m_xgudangin', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('ket', 255)->nullable();
            $table->date('tgl')->nullable();
            $table->string('ref_karyawan', 50)->nullable();
            $table->string('ref_gudang', 50)->nullable();
            $table->string('ref_magen', 50)->nullable();
            $table->boolean('validasi')->nullable()->default(false);
            $table->boolean('void')->nullable()->default(false);
            $table->string('ref_mmtransaksi', 50)->nullable();
            $table->date('tglvoid')->nullable();
            $table->string('ref_trxin', 50)->nullable();
            $table->string('kodetrxin', 50)->nullable();
            $table->integer('ref_jadwalprodd')->nullable();
            $table->date('tglvalid')->nullable();
            $table->string('ref_kodesesi', 255)->nullable();
            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            $table->timestamps();

            $table->foreign('ref_magen')->references('kode')->on('gor')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('ref_gudang')->references('kode')->on('m_mgudang')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('m_xgudangin');
    }
};
