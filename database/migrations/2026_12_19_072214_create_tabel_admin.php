<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — akun pengelola
        Schema::create('admin', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 100)->unique();
            $table->string('kata_sandi');
            $table->string('ref_mkaryawan', 17);
            $table->string('role', 30);
            $table->boolean('aktif')->default(true);
            $table->string('token_ingat', 100)->nullable();
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->timestamps();

            $table->foreign('ref_mkaryawan')->references('nik')->on('mkaryawan')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};
