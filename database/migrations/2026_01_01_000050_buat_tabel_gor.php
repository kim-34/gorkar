<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — data GOR
        Schema::create('gor', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 150);
            $table->string('slug', 150)->nullable();
            $table->string('slogan', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->string('jam_operasional', 100)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('instagram', 100)->nullable();
            $table->text('url_peta')->nullable();
            $table->string('gambar_utama', 255)->nullable();
            $table->boolean('aktif')->default(false);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->boolean('validasi')->nullable(); // status validasi data
            $table->boolean('void')->default(false);
            $table->string('ref_magen', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gor');
    }
};
