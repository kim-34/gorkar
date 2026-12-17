<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — jenis olahraga (kode contoh: tennis, badminton, table_tennis, mini_soccer)
        Schema::create('olahraga', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 100);
            $table->string('ikon', 10)->nullable();
            $table->boolean('aktif')->default(true);
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('olahraga');
    }
};
