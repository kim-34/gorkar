<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Modelbookinglapangan extends Model
{

    public const STATUS_LABEL = [
        'pending_payment' => 'Menunggu pembayaran',
        'confirmed'       => 'Terkonfirmasi',
        'completed'       => 'Selesai',
        'cancelled'       => 'Dibatalkan',
    ];

    protected $table = 'pemesanan_lapangan';

    protected $fillable = [
        'kode',
        'kode_pengguna',
        'kode_gor',
        'kode_lapangan',
        'tanggal_pemesanan',
        'nama_pemesan',
        'harga_per_jam',
        'total_jam',
        'subtotal_harga',
        'nominal_diskon',
        'ref_diskon',
        'total_harga',
        'ref_skema_pelunasan',
        'persentase_skema',
        'nominal_awal',
        'batas_pembayaran_pada',
        'status',
        'divalidasi_oleh',
        'divalidasi_pada',
        'dibatalkan_pada',
        'useri',
        'useru',
    ];

    protected $casts = [
        'tanggal_pemesanan'     => 'date',
        'batas_pembayaran_pada' => 'datetime',
        'divalidasi_pada'       => 'datetime',
        'dibatalkan_pada'       => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Modelpengguna::class, 'kode_pengguna', 'kode');
    }

    public function gor(): BelongsTo
    {
        return $this->belongsTo(Modeldatagor::class, 'kode_gor', 'kode');
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Modeldatalapangan::class, 'kode_lapangan', 'kode');
    }

    public function skema(): BelongsTo
    {
        return $this->belongsTo(Modelskemapelunasan::class, 'ref_skema_pelunasan', 'kode');
    }

    public function slots(): HasMany
    {
        return $this->hasMany(Modelslotpemesanan::class, 'kode_pemesanan', 'kode');
    }

    public function labelStatus(): string
    {
        return self::STATUS_LABEL[$this->status] ?? $this->status;
    }

    public function badgeStatus(): string
    {
        return match ($this->status) {
            'pending_payment' => 'bg-warning text-dark',
            'confirmed'       => 'bg-primary',
            'completed'       => 'bg-success',
            'cancelled'       => 'bg-secondary',
            default           => 'bg-light text-dark',
        };
    }

    public function bisaKonfirmasi(): bool
    {
        return $this->status === 'pending_payment';
    }

    public function bisaSelesai(): bool
    {
        return $this->status === 'confirmed';
    }

    public function bisaBatal(): bool
    {
        return in_array($this->status, ['pending_payment', 'confirmed'], true);
    }
    public function bisaDiubah(): bool
    {
        return $this->status === 'pending_payment';
    }
}
