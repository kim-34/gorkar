<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_mjeniscustomer', function (Blueprint $table) {

            $table->id();

            $table->string('nama', 100)->nullable();
            $table->string('kode', 10)->unique();
            $table->string('ket', 255)->nullable();
            $table->string('kodedev', 5)->nullable();


            // Flags & ordering
            $table->boolean('coorporate')->nullable();
            $table->smallInteger('urutan')->nullable();
            $table->boolean('aktif')->nullable();
            $table->boolean('wajibttt')->nullable();

            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_mjeniscustomer');
    }
};
