<?php

namespace App\Models\Masterdata;

use App\Models\Modeldatabarang;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('msatuan')]
#[Fillable([
    'useri',
    'useru',
    'kode',
    'nama',
    'ket',
])]
class Modelsatuan extends Model
{
    public function databarang(): HasMany
    {
        return $this->hasMany(Modeldatabarang::class, 'ref_satuan', 'kode');
    }
}
