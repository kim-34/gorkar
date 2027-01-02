<?php

namespace App\Models;

use App\Models\Barang\ModelMsatbrg;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('detail_pesanan_barang')]
#[Fillable([
    'kode',
    'kode_pesanan_barang',
    'kode_barang_sewa',
    'kode_varian_barang_sewa',
    'jenis_transaksi',
    'nama_barang',
    'harga_satuan',
    'ref_msatbrg',
    'jumlah',
    'lama',
    'subtotal',
    'useri',
    'useru',
])]
class Modeldetailpesanbarang extends Model
{
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Modeldetailpesanbarang::class, 'kode_pesanan_barang', 'kode');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(ModelMsatbrg::class, 'ref_msatbrg', 'kode');
    }

    // public function barang(): BelongsTo
    // {
    //     return $this->belongsTo(Modeldatabarang::class, 'kode_barang_sewa', 'kode');
    // }

    // public function varian(): BelongsTo
    // {
    //     return $this->belongsTo(Modelvarianbarang::class, 'kode_varian_barang_sewa', 'kode');
    // }
}
