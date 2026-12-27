<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiskonSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('m_diskon')->updateOrInsert(
            ['kode' => 'DEMO-BOOKING10'],
            [
                'nama' => 'Contoh Diskon Booking 10%',
                'deskripsi' => 'Contoh data untuk pengembangan; belum aktif atau divalidasi.',
                'jenis_potongan' => 'persentase',
                'nilai' => 10,
                'maksimal_potongan' => 50000,
                'minimum_transaksi' => 100000,
                'berlaku_untuk' => 'booking_lapangan',
                'kode_gor' => null,
                'tanggal_mulai' => null,
                'waktu_mulai' => null,
                'tanggal_berakhir' => null,
                'waktu_berakhir' => null,
                'kuota_total' => 100,
                'kuota_per_pengguna' => 1,
                'aktif' => false,
                'validasi' => false,
                'validated' => null,
                'tglvalidasi' => null,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
