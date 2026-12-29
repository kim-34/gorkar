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
        Schema::create('mbarang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', '30')->unique();
            $table->string('Nama', '255');
            $table->string('ref_jenisbarang', '30')->nullable();
            $table->string('ref_mkategori', '30')->nullable();
            $table->text('ket');
            $table->text('foto');
            $table->boolean('reguler')->default(false);
            $table->boolean('nonstok')->default(false);
            $table->boolean('void')->default(false);
            $table->string('useri', '30');
            $table->string('useru', '30');
            $table->timestamps();


            $table->foreign('ref_jenisbarang')->references('kode')->on('mjenisbarang')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('ref_mkategori')->references('kode')->on('mkategori')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mbarang');
    }
};
