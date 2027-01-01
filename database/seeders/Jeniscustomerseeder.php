<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Jeniscustomerseeder extends Seeder
{
    public function run(): void
    {
        $now = now()->format('Y-m-d H:i:s');

        $rows = [
            [
                'id' => 1,
                'nama' => 'Retail / Perorangan',
                'kode' => 'RTL',
                'ket' => 'Pelanggan individu non-perusahaan',
                'kodedev' => 'RTL',
                'coorporate' => false,
                'urutan' => 1,
                'aktif' => true,
                'wajibttt' => false,
                'useri' => 'system',
                'useru' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'nama' => 'Corporate / Perusahaan',
                'kode' => 'CRP',
                'ket' => 'Pelanggan badan usaha atau instansi',
                'kodedev' => 'CRP',
                'coorporate' => true,
                'urutan' => 2,
                'aktif' => true,
                'wajibttt' => true,
                'useri' => 'system',
                'useru' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('m_mjeniscustomer')->upsert(
            $rows,
            ['id'],
            [
                'nama',
                'kode',
                'ket',
                'kodedev',
                'coorporate',
                'urutan',
                'aktif',
                'wajibttt',
                'useru',
                'updated_at',
            ]
        );

        // Sinkronkan sequence bigserial PostgreSQL agar INSERT berikutnya tidak bentrok ID
        if (DB::getDriverName() === 'pgsql') {
            DB::statement(
                "SELECT setval(pg_get_serial_sequence('m_mjeniscustomer', 'id'), COALESCE((SELECT MAX(id) FROM m_mjeniscustomer), 1), true)"
            );
        }
    }
}
