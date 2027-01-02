<?php

namespace App\Models\Barang;

use App\Models\Modeldetailpesanbarang;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('msatbrg')]
#[Fillable([])]
class ModelMsatbrg extends Model
{
    public function detail_pesanan(): HasMany
    {
        return $this->hasMany(Modeldetailpesanbarang::class, 'ref_msatbrg', 'kode');
    }
}
