<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('skema_pelunasan')]
#[Fillable([
    'kode',
    'nama',
    'jenis',
    'persentase_awal',
    'aktif',
    'is_default',
    'urutan',
    'useri',
    'useru',
])]
class Modelskemapelunasan extends Model
{
    protected $casts = [
        'persentase_awal' => 'decimal:2',
        'aktif'           => 'boolean',
        'is_default'      => 'boolean',
        'urutan'          => 'integer',
    ];
}
