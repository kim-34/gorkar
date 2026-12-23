<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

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
    public const STATUS_PENDING = 'pending';
    public const STATUS_READY = 'ready';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_LABEL = [
        self::STATUS_PENDING => 'Menunggu',
        self::STATUS_READY => 'Siap',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    public const STATUS_BADGE = [
        self::STATUS_PENDING => 'text-bg-warning',
        self::STATUS_READY => 'text-bg-info',
        self::STATUS_COMPLETED => 'text-bg-success',
        self::STATUS_CANCELLED => 'text-bg-secondary',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'dibatalkan_pada' => 'datetime',
        ];
    }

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

    public function scopeDenganStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeCari(Builder $query, string $kata): Builder
    {
        return $query->where(function (Builder $q) use ($kata) {
            $q->where('kode', 'like', "%{$kata}%")
                ->orWhereHas('pengguna', fn(Builder $p) => $p->where('nama', 'like', "%{$kata}%"));
        });
    }

    /** Hanya pesanan yang belum diproses boleh diubah isinya. */
    public function bisaDiubah(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function bisaDivalidasi(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_READY], true);
    }

    /** Pesanan yang sudah selesai tidak bisa dibatalkan. */
    public function bisaDibatalkan(): bool
    {
        return $this->bisaDivalidasi();
    }

    public function tandaiSelesai(?string $operator): void
    {
        if (! $this->bisaDivalidasi()) {
            throw new LogicException("Pesanan {$this->kode} tidak bisa divalidasi pada status {$this->status}.");
        }

        $this->update([
            'status' => self::STATUS_COMPLETED,
            'useru' => $operator,
        ]);
    }

    public function batalkan(?string $operator): void
    {
        if (! $this->bisaDibatalkan()) {
            throw new LogicException("Pesanan {$this->kode} tidak bisa dibatalkan pada status {$this->status}.");
        }

        $this->update([
            'status' => self::STATUS_CANCELLED,
            'dibatalkan_pada' => now(),
            'useru' => $operator,
        ]);
    }

    public function labelStatus(): string
    {
        return self::STATUS_LABEL[$this->status] ?? $this->status;
    }

    public function badgeStatus(): string
    {
        return self::STATUS_BADGE[$this->status] ?? 'text-bg-light';
    }
}
