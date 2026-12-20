<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('admin')]
#[Fillable([
    'id',
    'kode',
    'nama',
    'kata_sandi',
    'ref_mkaryawan',
    'role',
    'aktif',
    'useri',
    'useru',
])]
class Modeldataadmin extends Model
{
    public function karyawan():BelongsTo
    {
        return $this->belongsTo(
            Modeldatakaryawan::class,
            'ref_mkaryawan',
            'nik'
        );
    }
}
