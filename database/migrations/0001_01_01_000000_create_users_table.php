<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MASTER — akun pengunjung
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('ref_court', 30)->nullable();
            $table->string('nama', 100);
            $table->string('email', 150)->unique();
            $table->string('telepon', 20)->nullable();
            $table->string('kata_sandi');
            $table->timestamp('email_terverifikasi_pada')->nullable();
            $table->string('token_ingat', 100)->nullable();
            $table->string('useri', 30)->nullable();   // kode pengguna/admin yang menginput data
            $table->string('useru', 30)->nullable();    // kode pengguna/admin yang terakhir mengubah data
            $table->boolean('validasi')->nullable();
            $table->boolean('void')->nullable();
            $table->timestamps();
        });

        // Tabel sistem Laravel — nama & kolomnya SENGAJA tidak diterjemahkan
        // (dibaca langsung oleh framework: reset password & session database).
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('pengguna');
    }
};
