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
        Schema::create('tacces', function (Blueprint $table) {
            $table->id();
            $table->string('ref_kode', '30');
            $table->string('ref_kode_akses', '40');
            $table->string('useri', '25')->nullable();
            $table->string('useru', '25')->nullable();
            $table->timestamps();

            $table->unique(['ref_kode', 'ref_kode_akses']);

            $table->foreign('ref_kode')->references('kode')->on('admin')->restrictOnDelete();
            $table->foreign('ref_kode_akses')->references('kode')->on('taction')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tacces');
    }
};
