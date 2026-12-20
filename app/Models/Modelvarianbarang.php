<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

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
    //
}
