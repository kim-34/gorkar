<?php

namespace App\Models;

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
    'jumlah',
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

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Modeldatabarang::class, 'kode_barang_sewa', 'kode');
    }

    public function varian(): BelongsTo
    {
        return $this->belongsTo(Modelvarianbarang::class, 'kode_varian_barang_sewa', 'kode');
    }
}
