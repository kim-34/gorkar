<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Casts;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('mkaryawan')]
#[Fillable([
    'useri',
    'useru',
    'nik',
    'nama',
    'tempatlahir',
    'tgllahir',
    'kelamin',
    'ref_magama',
    'phone',
    'tglmasuk',
    'tglangkat',
    'void'
])]

class Modeldatakaryawan extends Model
{
    use HasFactory;

    protected function casts():array{
        return [
            'tgllahir'  => 'date',
            'tglmasuk'  => 'date',
            'tglangkat' => 'date',
        ];
    }

    //
}
