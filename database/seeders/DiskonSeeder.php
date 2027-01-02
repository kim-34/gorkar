<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DiskonSeeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('m_diskon', [
            [
                'kode' => 'DEMO-BOOKING10',
                'nama' => 'Contoh Diskon Booking 10%',
                'deskripsi' => 'Diskon contoh untuk development/testing',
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
            ],
            [
                'kode' => 'TEST-BOOKING10',
                'nama' => 'Diskon Tes Booking 10%',
                'deskripsi' => 'Diskon contoh untuk development/testing',
                'jenis_potongan' => 'persentase',
                'nilai' => 10,
                'maksimal_potongan' => 50000,
                'minimum_transaksi' => 100000,
                'berlaku_untuk' => 'booking_lapangan',
                'kode_gor' => null,
                'tanggal_mulai' => now()->subDays(7)->toDateString(),
                'waktu_mulai' => null,
                'tanggal_berakhir' => now()->addDays(90)->toDateString(),
                'waktu_berakhir' => null,
                'kuota_total' => 100,
                'kuota_per_pengguna' => 2,
                'aktif' => true,
                'validasi' => true,
                'validated' => 'ADM-001',
                'tglvalidasi' => $now,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'TEST-KARTINI15',
                'nama' => 'Diskon Tes Kartini 15%',
                'deskripsi' => 'Diskon contoh untuk development/testing',
                'jenis_potongan' => 'persentase',
                'nilai' => 15,
                'maksimal_potongan' => 30000,
                'minimum_transaksi' => 50000,
                'berlaku_untuk' => 'booking_lapangan',
                'kode_gor' => 'GOR-001',
                'tanggal_mulai' => now()->subDays(7)->toDateString(),
                'waktu_mulai' => null,
                'tanggal_berakhir' => now()->addDays(90)->toDateString(),
                'waktu_berakhir' => null,
                'kuota_total' => 10,
                'kuota_per_pengguna' => 1,
                'aktif' => true,
                'validasi' => true,
                'validated' => 'ADM-001',
                'tglvalidasi' => $now,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['kode']);
    }
}
