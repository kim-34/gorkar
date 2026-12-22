<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — menu café
        Schema::create('menu_kafe', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_gor', 30);
            $table->string('nama', 150);
            $table->string('kategori', 100)->nullable();
            $table->decimal('harga', 12, 2);
            $table->string('foto', 255)->nullable();
            $table->boolean('tersedia')->default(true);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->timestamps();

            $table->foreign('kode_gor')->references('kode')->on('gor')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_kafe');
    }
};
