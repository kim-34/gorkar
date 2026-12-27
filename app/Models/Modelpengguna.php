<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('pengguna')]
#[Fillable([
    'kode',
    'ref_court',
    'nama',
    'email',
    'telepon',
    'kata_sandi',
    'email_terverifikasi_pada',
    'validasi',
    'void',
])]
class Modelpengguna extends Model
{
    //
}
