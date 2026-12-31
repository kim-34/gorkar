<?php

namespace App\Models\Barang;

use App\Models\Customer\ModelMjeniscustomer;
use App\Models\ModelMagen;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('m_mjenisharga')]
#[Fillable([
     'kode', 'ref_mbarang', 'ref_msatbrg', 'ref_mjeniscustomer',
        'ref_magen', 'harga', 'ket', 'useri', 'useru',
])]
class ModelMjenisharga extends Model
{
     protected $casts = ['harga' => 'float'];

      public function satuan()
    {
        return $this->belongsTo(ModelMsatbrg::class, 'ref_msatbrg', 'kode');
    }

    public function customer()
    {
        return $this->belongsTo(ModelMjeniscustomer::class, 'ref_mjeniscustomer', 'kode');
    }

    public function agen()
    {
        return $this->belongsTo(ModelMagen::class, 'ref_magen', 'kode');
    }
}
