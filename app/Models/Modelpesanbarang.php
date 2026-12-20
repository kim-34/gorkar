<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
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
    public function detail_pesanan():HasMany
    {
        return $this->hasMany(Modeldetailpesanbarang::class, 'kode_pesanan', 'kode');
    }
}
