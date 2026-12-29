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
        Schema::create('mjenisbarang', function (Blueprint $table) {

            $table->id();

            $table->string('kode', 25)->unique();
            $table->string('nama', 100);
            $table->text('ket')->nullable();

            $table->string('kodedev', 50)->nullable();
            $table->string('tlc', 25)->nullable();
            $table->string('useri', 50);
            $table->string('useru', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mjenisbarang');
    }
};
