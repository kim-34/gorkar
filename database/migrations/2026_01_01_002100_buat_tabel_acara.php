<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — event & turnamen
        Schema::create('acara', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('kode_gor', 30);
            $table->string('kode_olahraga', 30)->nullable();
            $table->string('judul', 200);
            $table->date('tanggal_acara');
            $table->text('deskripsi')->nullable();
            $table->string('gambar_poster', 255)->nullable();
            $table->decimal('total_hadiah', 12, 2)->nullable();
            $table->decimal('biaya_pendaftaran', 12, 2)->nullable();
            $table->boolean('diterbitkan')->default(true);
            $table->string('useri', 30)->nullable();
            $table->string('useru', 30)->nullable();
            $table->boolean('validasi')->nullable();
            $table->boolean('void')->default(false);
            $table->timestamps();

            $table->foreign('kode_gor')->references('kode')->on('gor')->cascadeOnDelete();
            $table->foreign('kode_olahraga')->references('kode')->on('olahraga')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acara');
    }
};
