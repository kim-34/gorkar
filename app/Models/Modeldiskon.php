<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

#[Table('')]
#[Fillable([
    'kode',
    'nama',
    'deskripsi',
    'jenis_potongan',
    'nilai',
    'maksimal_potongan',
    'minimum_transaksi',
    'berlaku_untuk',
    'kode_gor',
    'tanggal_mulai',
    'waktu_mulai',
    'tanggal_berakhir',
    'waktu_berakhir',
    'kuota_total',
    'kuota_per_pengguna',
    'aktif',
    'validasi',
    'tglvalidasi',
    'useri',
    'useru',
])]
class Modeldiskon extends Model
{
    public static function potonganUntuk(
        string $kode,
        float $subtotal,
        Carbon $tanggal,
        string $kodeGor,
        string $kodePengguna,
        ?string $kecualiPemesanan = null
    ): float {
        $d = static::where('kode', $kode)->first();

        if (! $d) {
            throw new InvalidArgumentException('Kode diskon tidak ditemukan.');
        }
        if (! $d->aktif || ! $d->validasi) {
            throw new InvalidArgumentException('Diskon belum aktif atau belum divalidasi.');
        }
        if ($d->berlaku_untuk !== 'booking_lapangan') {
            throw new InvalidArgumentException('Diskon ini tidak berlaku untuk booking lapangan.');
        }
        if ($d->kode_gor && $d->kode_gor !== $kodeGor) {
            throw new InvalidArgumentException('Diskon ini tidak berlaku di GOR yang dipilih.');
        }
        if ($d->tanggal_mulai && $tanggal->lt(Carbon::parse($d->tanggal_mulai))) {
            throw new InvalidArgumentException('Diskon belum berlaku pada tanggal ini.');
        }
        if ($d->tanggal_berakhir && $tanggal->gt(Carbon::parse($d->tanggal_berakhir))) {
            throw new InvalidArgumentException('Diskon sudah berakhir.');
        }
        if ($subtotal < (float) $d->minimum_transaksi) {
            throw new InvalidArgumentException(
                'Minimum transaksi Rp ' . number_format($d->minimum_transaksi, 0, ',', '.') . ' belum terpenuhi.'
            );
        }

        $dipakai = DB::table('penggunaan_diskon')
            ->where('kode_diskon', $kode)
            ->where('status', 'dipakai')
            ->when($kecualiPemesanan, fn($q, $k) => $q->where('kode_pemesanan', '!=', $k));

        if ($d->kuota_total !== null && (clone $dipakai)->count() >= $d->kuota_total) {
            throw new InvalidArgumentException('Kuota diskon sudah habis.');
        }
        if (
            $d->kuota_per_pengguna !== null
            && (clone $dipakai)->where('kode_pengguna', $kodePengguna)->count() >= $d->kuota_per_pengguna
        ) {
            throw new InvalidArgumentException('Pengguna ini sudah mencapai batas pemakaian diskon.');
        }


        $potongan = $d->jenis_potongan === 'persentase'
            ? $subtotal * (float) $d->nilai / 100
            : (float) $d->nilai;

        if ($d->maksimal_potongan !== null) {
            $potongan = min($potongan, (float) $d->maksimal_potongan);
        }

        return round(min($potongan, $subtotal), 2);
    }
}
