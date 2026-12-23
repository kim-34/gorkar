<?php

namespace App\Models;

use App\Models\Masterdata\Modelsatuan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    'ref_satuan',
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

    public function varians(): HasMany
    {
        return $this->hasMany(
            Modelvarianbarang::class,
            'kode_barang_sewa',
            'kode'
        );
    }
    public function satuans(): BelongsTo
    {
        return $this->belongsTo(Modelsatuan::class, 'ref_satuan', 'kode');
    }
}
