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
            Schema::create('m_mgudang',function(Blueprint $table){
                $table->id();
                $table->string('kode','30')->unique();
                $table->text('nama');
                $table->text('ket')->nullable();
                $table->string('ref_magen','25')->nullable();
                $table->boolean('isallitem','25')->nullable();
                $table->boolean('def','25')->nullable();
                $table->string('ref_mmjenisgudang','25')->nullable();
                $table->string('ref_mkategori','25')->nullable();
                $table->boolean('terbatas')->nullable();
                $table->string('ref_kelompok','25')->nullable();
                $table->string('kodex','30')->nullable();
                $table->integer('idx')->nullable();

                $table->string('useri','25')->nullable();
                $table->string('useru','25')->nullable();
                $table->timestamps();

                $table->foreign('ref_magen')->references('kode')->on('magen');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_mgudang');
    }
};
