<?php

namespace App\Models;

use App\Models\Customer\Modeljeniscustomer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    'void',
    'ref_jeniscust'
])]
class Modeldatamember extends Model
{
    protected function jeniscust(): BelongsTo
    {
        return $this->belongsTo(Modeljeniscustomer::class, 'ref_jeniscust', 'kode');
    }
}
