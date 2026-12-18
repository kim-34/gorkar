<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('klub')]
#[Fillable([
    'kode',
    'kode_gor',
    'kode_olahraga',
    'nama',
    'foto',
    'tingkat',
    'jadwal',
    'deskripsi',
    'iuran_bulanan',
    'kuota',
    'aktif',
    'useri',
    'useru',
    'void',
    'validasi'
])]
class Modeldataklub extends Model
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
