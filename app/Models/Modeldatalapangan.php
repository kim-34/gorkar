<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('lapangan')]

#[Fillable([
    'id',
    'kode',
    'kode_gor',
    'kode_olahraga',
    'nama',
    'jenis_lapangan',
    'kapasitas',
    'harga_per_jam',
    'jam_buka',
    'jam_tutup',
    'aktif',
    'useri',
    'useru'
])]
class Modeldatalapangan extends Model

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
}
