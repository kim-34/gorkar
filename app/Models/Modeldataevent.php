<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('acara')]
#[Fillable(
    [
        'id',
        'kode',
        'kode_gor',
        'kode_olahraga',
        'judul',
        'tanggal_acara',
        'deskripsi',
        'gambar_poster',
        'total_hadiah',
        'biaya_pendaftaran',
        'diterbitkan',
        'useri',
        'useru',
        'validasi',
        'void',
    ]
)]
class Modeldataevent extends Model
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
