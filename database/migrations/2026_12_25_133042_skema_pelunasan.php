<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skema_pelunasan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 100);
            $table->enum('jenis', ['lunas', 'dp']);
            $table->decimal('persentase_awal', 5, 2);
            $table->boolean('aktif')->default(true);
            $table->boolean('is_default')->default(false);
            $table->unsignedSmallInteger('urutan')->default(0);

            $table->boolean('validasi')->nullable();
            $table->boolean('void')->nullable();
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();
            $table->timestamps();

            $table->index(['aktif', 'urutan']);
        });

        Schema::table('pendaftaran_acara', function (Blueprint $table) {
            $table->foreign('ref_skema_pelunasan')
                ->references('kode')
                ->on('skema_pelunasan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_acara', function (Blueprint $table) {
            $table->dropForeign(['ref_skema_pelunasan']);
            $table->dropColumn(['ref_skema_pelunasan', 'persentase_skema']);
        });

        Schema::dropIfExists('skema_pelunasan');
    }
};
