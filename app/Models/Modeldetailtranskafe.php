<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('detail_pesanan_kafe')]
#[Fillable([
    'kode',
    'kode_pesanan_kafe',
    'kode_menu_kafe',
    'nama_menu',
    'harga_satuan',
    'jumlah',
    'subtotal',
    'useri',
    'useru',
])]
class Modeldetailtranskafe extends Model
{
    protected function casts(): array
    {
        return [
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'jumlah' => 'integer',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Modeltranskafe::class, 'kode_pesanan_kafe', 'kode');
    }

    // Sesuaikan nama class dengan model menu kafe di project
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Modelmenukafe::class, 'kode_menu_kafe', 'kode');
    }
}
