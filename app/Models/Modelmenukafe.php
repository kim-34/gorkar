<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('menu_kafe')]
#[Fillable([
    'kode',
        'kode_gor',
        'nama',
        'kategori',
        'harga',
        'foto',
        'tersedia','useri','useru'
])]
class Modelmenukafe extends Model
{
    public function gor():BelongsTo
    {
        return $this->belongsTo(Modeldatagor::class,'kode_gor','kode');
    }
}
