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
        Schema::table('barang_sewa', function (Blueprint $table) {
            $table->string('ref_satuan', '30')->nullable()->after('satuan');
            $table->foreign('ref_satuan')
                ->references('kode')
                ->on('msatuan')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang_sewa', function (Blueprint $table) {
            $table->dropForeign(['ref_msatuan']);
            $table->dropColumn('ref_satuan');
        });
    }
};
