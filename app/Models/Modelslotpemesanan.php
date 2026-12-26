<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('slot_pemesanan')]
#[Fillable([
    'kode',
    'kode_pemesanan',
    'kode_lapangan',
    'tanggal_pemesanan',
    'jam_mulai',
    'jam_selesai',
    'useri',
    'useru',
])]
class Modelslotpemesanan extends Model
{
    protected $casts = [
        'persentase_awal' => 'decimal:2',
        'aktif'           => 'boolean',
        'is_default'      => 'boolean',
        'urutan'          => 'integer',
    ];
}
