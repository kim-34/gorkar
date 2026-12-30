<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('msatbrg', function (Blueprint $table) {
            $table->id(); // serial4 / bigserial

            $table->string('ref_mbarang', 30);
            $table->string('ref_msatuan', 30);

            $table->float('konv')->nullable(); // float4

            $table->string('ket', 255)->nullable();
            $table->string('nama', 100)->nullable();
            $table->smallInteger('urutan')->nullable(); // int2
            $table->string('kode', 100)->nullable();
            $table->boolean('def')->default(false); // bool

            $table->float('p')->nullable(); // float4
            $table->float('l')->nullable(); // float4
            $table->float('t')->nullable(); // float4
            $table->string('useri', 50)->nullable();
            $table->string('useru', 50)->nullable();
            $table->timestamps();

            $table->foreign('ref_mbarang')
                ->references('kode')
                ->on('mbarang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('ref_msatuan')
                ->references('kode')
                ->on('msatuan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->index(['ref_mbarang', 'ref_msatuan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('msatbrg');
    }
};
