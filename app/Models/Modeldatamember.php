<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('pengguna')]
#[Fillable([
    'id',
    'kode',
    'nama',
    'email',
    'telepon',
    'kata_sandi',
    'useri',
    'useru',
    'validasi',
    'void'
])]
class Modeldatamember extends Model
{
    //
}
