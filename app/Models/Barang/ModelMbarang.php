<?php

namespace App\Models\Barang;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('mbarang')]
#[Fillable([])]
class ModelMbarang extends Model
{
     public function hargaList()
    {
        return $this->hasMany(ModelMjenisharga::class, 'ref_mbarang', 'kode');
    }
}
