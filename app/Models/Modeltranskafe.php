<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('pesanan_kafe')]
#[Fillable([
    'kode',
'kode_pengguna',
'kode_gor',
'total_harga',
'status',
'dibatalkan_pada',
'useri',
'useru',
])]
class Modeltranskafe extends Model
{
     public function detail(): HasMany
    {
        return $this->hasMany(Modeldetailtranskafe::class, 'kode_pesanan_kafe', 'kode');
    }

    // Sesuaikan nama class dengan model pengguna di project
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Modeldatamember::class, 'kode_pengguna', 'kode');
    }

    // Sesuaikan nama class dengan model GOR di project
    public function gor(): BelongsTo
    {
        return $this->belongsTo(Modeldatagor::class, 'kode_gor', 'kode');
    }
}
