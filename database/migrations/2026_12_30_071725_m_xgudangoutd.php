<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_xgudangoutd', function (Blueprint $table) {
            $table->id();
            $table->string('ket', 255)->nullable();
            $table->string('ref_brg', 50)->nullable();
            $table->string('ref_satbrg', 50)->nullable();
            $table->string('ref_gudangout', 50)->nullable();
            $table->float('jumlah')->nullable(); // float4
            $table->double('hpp')->nullable(); // float8


            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            $table->timestamps();

            $table->foreign('ref_brg')
                ->references('kode') // sesuaikan dengan kolom pada unique key mbarang_kode_key
                ->on('mbarang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('ref_gudangout')
                ->references('kode') // sesuaikan dengan kolom pada unique key m_xgudangout_kode_key
                ->on('m_xgudangout')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('ref_satbrg')
                ->references('kode') // sesuaikan dengan kolom pada unique key msatbrg_kode_key
                ->on('msatbrg')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_xgudangoutd');
    }
};
