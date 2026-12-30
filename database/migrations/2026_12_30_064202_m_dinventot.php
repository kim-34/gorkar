<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('m_dinventot', function (Blueprint $table) {
            $table->id();
            
            $table->string('ref_mbarang', 50)->nullable();
            $table->string('ref_mmgudang', 50)->nullable();
            $table->string('ref_magen', 50)->nullable();
            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            
            $table->date('tglstok')->nullable();
            $table->dateTime('datei')->useCurrent();
            $table->dateTime('dateu')->nullable();
        });

        DB::statement('ALTER TABLE m_dinventot ADD COLUMN jumlah numeric NULL');
        DB::statement('ALTER TABLE m_dinventot ADD COLUMN minstok numeric NULL');
        DB::statement('ALTER TABLE m_dinventot ADD COLUMN salstok numeric NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_dinventot');
    }
};
