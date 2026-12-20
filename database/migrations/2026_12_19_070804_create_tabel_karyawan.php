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
        Schema::create('mkaryawan', function (Blueprint $table) {
            $table->id();
            $table->string('useri', '30')->nullable();
            $table->string('useru', '30')->nullable();
            $table->string('nik', '17')->unique();
            $table->string('nama', '200')->nullable();
            $table->string('tempatlahir', '200')->nullable();
            $table->date('tgllahir')->nullable();
            $table->string('kelamin', '20')->nullable();
            $table->string('ref_magama', '20')->nullable();
            $table->string('phone', '20')->nullable();
            $table->date('tglmasuk')->nullable();
            $table->date('tglangkat')->nullable();
            $table->boolean('void')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mkaryawan');
    }
};
