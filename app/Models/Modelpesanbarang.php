<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('pesanan_barang')]
#[Fillable([
    'kode',
    'tanggal_pesanan',
    'kode_pengguna',
    'kode_gor',
    'total_harga',
    'status',
    'dibatalkan_pada',
    'useri',
    'useru',
    'void'
])]
class Modelpesanbarang extends Model
{
    public function gor(): BelongsTo
    {
        return $this->belongsTo(Modeldatagor::class, 'kode_gor', 'kode');
    }
    public function olahraga(): BelongsTo
    {
        return $this->belongsTo(Modeldataolahraga::class, 'kode_olahraga', 'kode');
    }
    public function users(): BelongsTo
    {
        return $this->belongsTo(Modeldatamember::class, 'kode_pengguna', 'kode');
    }
    public function detail_pesanan(): HasMany
    {
        return $this->hasMany(Modeldetailpesanbarang::class, 'kode_pesanan_barang', 'kode');
    }
}
