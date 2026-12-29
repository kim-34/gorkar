<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('mbarang')]
#[Fillable([
    'kode',
    'Nama',
    'ref_jenisbarang',
    'ref_mkategori',
    'ket',
    'foto',
    'reguler',
    'nonstok',
    'useri',
    'useru',
    'void'
])]
class Masterbarang extends Model
{
    protected function casts(): array
    {
        return [
            'reguler' => 'boolean',
            'nonstok' => 'boolean',
        ];
    }
}
