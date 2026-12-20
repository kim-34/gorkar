<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('barang_sewa')]
#[Fillable([
    'kode',
    'kode_gor',
    'kode_olahraga',
    'nama',
    'satuan',
    'harga_sewa',
    'harga_beli',
    'stok',
    'punya_varian',
    'aktif',
    'void',
    'validasi'
])]
class Modeldatabarang extends Model
{
    public function olahraga(): BelongsTo
    {
        return $this->belongsTo(
            Modeldataolahraga::class,
            'kode_olahraga',
            'kode'
        );
    }
    public function gor(): BelongsTo
    {
        return $this->belongsTo(
            Modeldatagor::class,
            'kode_gor',
            'kode'
        );
    }

    public function varian(): BelongsTo
    {
        return $this->belongsTo(
            Modelvarianbarang::class,
            'kode',
            'kode_barang_sewa'
        );
    }
}
