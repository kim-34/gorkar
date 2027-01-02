<?php

use App\Models\Modeldetailpesanbarang;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tabel = (new Modeldetailpesanbarang)->getTable();
        $adaSatuan = Schema::hasColumn($tabel, 'kode_satuan');

        Schema::table($tabel, function (Blueprint $t) use ($adaSatuan) {
            $t->unsignedInteger('lama')->default(1);
            if (! $adaSatuan) {
                $t->string('kode_satuan')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table((new Modeldetailpesanbarang)->getTable(), fn (Blueprint $t) => $t->dropColumn('lama'));
    }
};