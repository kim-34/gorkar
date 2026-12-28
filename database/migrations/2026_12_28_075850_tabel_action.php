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
        Schema::create('taction', function (Blueprint $table) {
            $table->id();
            $table->string('kode', '40')->unique();
            $table->string('nama', '100');
            $table->string('kategori_menu', '100')->nullable();
            $table->boolean('ismobile')->nullable();
            $table->integer('urutan')->default('0');
            $table->string('useri', '25')->nullable();
            $table->string('useru', '25')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taction');
    }
};
