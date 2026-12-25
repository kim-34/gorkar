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
        Schema::create('msatuan',function(Blueprint $table){
            $table->id();
            $table->string('useri',30)->nullable();
            $table->string('useru',30)->nullable();
            $table->string('kode',30)->unique();
            $table->string('nama',30)->nullable();
            $table->string('ket',30)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('msatuan');
    }
};
