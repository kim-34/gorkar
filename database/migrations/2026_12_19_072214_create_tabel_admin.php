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
            $table->string('kode_gor', 30)->nullable();
            $table->string('nama', 100);
            $table->string('email', 150)->unique()->nullable();
            $table->string('ref_mkaryawan', 100)->nullable();
            $table->string('kata_sandi');
            $table->enum('peran', ['super_admin', 'venue_admin', 'cashier'])->default('venue_admin');
            $table->boolean('aktif')->default(true);
            $table->string('token_ingat', 100)->nullable();
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();
            $table->boolean('void')->nullable();
            $table->boolean('validasi')->nullable();
            $table->timestamps();

            $table->foreign('ref_mkaryawan')->references('nik')->on('mkaryawan')->cascadeOnUpdate();
            $table->foreign('kode_gor')->references('kode')->on('gor')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};
