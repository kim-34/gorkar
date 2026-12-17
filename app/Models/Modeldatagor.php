<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('gor')]
#[Fillable([
    'id',
    'kode',
    'nama',
    'slug',
    'slogan',
    'alamat',
    'jam_operasional',
    'whatsapp',
    'instagram',
    'url_peta',
    'gambar_utama',
    'aktif',
    'void',
    'validasi',
    'created_at',
    'updated_at'
])]
class Modeldatagor extends Model
{
    //
}
