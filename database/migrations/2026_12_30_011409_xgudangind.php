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
        Schema::create('m_xgudangind', function (Blueprint $table) {
            $table->id();
            $table->string('ref_gudangin', 50)->nullable();
            $table->string('ref_brg', 50)->nullable();
            $table->string('ref_satbrg', 50)->nullable();
            $table->integer('jumlah')->default(0);
            $table->string('ket', 50)->nullable();
            $table->string('hargainv', 50)->nullable();
            $table->string('umurinv', 50)->nullable();
            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            $table->timestamps();

            $table->foreign('ref_gudangin')->references('kode')->on('m_xgudangin')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
