<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('varian_barang_sewa')]
#[Fillable([
    'kode',
    'kode_barang_sewa',
    'nama_varian',
    'harga_sewa',
    'stok',
    'useri',
    'useru',
    ])]
class Modelvarianbarang extends Model
{
    public function barangSewa(): BelongsTo
    {
        return $this->belongsTo(
            Modeldatabarang::class,
            'kode_barang_sewa',
            'kode'
        );
    }
}
