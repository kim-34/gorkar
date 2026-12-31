<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_mjenisharga', function (Blueprint $table) {
            // Primary key (serial4 / auto-increment integer)
            $table->increments('id');
            $table->string('kode', 100)->nullable();
            // Reference / foreign key columns
            $table->string('ref_mbarang', 100)->nullable();
            $table->string('ref_msatbrg', 100)->nullable();
            $table->string('ref_mjeniscustomer', 100)->nullable();
            $table->string('ref_magen', 100)->nullable();

            // Main columns
            $table->double('harga')->nullable();
            $table->text('ket')->nullable();
            // Audit & metadata columns
            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            $table->timestamps();

            // Foreign keys (CASCADE on update & delete)
            $table->foreign('ref_magen')
                ->references('kode')
                ->on('magen')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('ref_mbarang')
                ->references('kode')
                ->on('mbarang')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('ref_mjeniscustomer')
                ->references('kode')
                ->on('m_mjeniscustomer')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('ref_msatbrg', )
                ->references('kode')
                ->on('msatbrg')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_mjenisharga');
    }
};
