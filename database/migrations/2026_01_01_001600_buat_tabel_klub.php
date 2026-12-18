<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — klub / akademi
        Schema::create('klub', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_gor', 30);
            $table->string('kode_olahraga', 30);
            $table->string('nama', 150);
            $table->string('foto', 255)->nullable();
            $table->string('tingkat', 100)->nullable();
            $table->string('jadwal', 150)->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('iuran_bulanan', 12, 2)->nullable();
            $table->unsignedInteger('kuota')->nullable();
            $table->boolean('aktif')->default(false);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->boolean('validasi')->nullable();
            $table->boolean('void')->default(false);
            $table->timestamps();

            $table->foreign('kode_gor')->references('kode')->on('gor')->cascadeOnUpdate();
            $table->foreign('kode_olahraga')->references('kode')->on('olahraga')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klub');
    }
};
