<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class Jeniscustomerseeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('m_mjeniscustomer', [
            [
                'nama' => 'Retail / Perorangan',
                'kode' => 'RTL',
                'ket' => 'Pelanggan individu non-perusahaan',
                'kodedev' => 'RTL',
                'coorporate' => false,
                'urutan' => 1,
                'aktif' => true,
                'wajibttt' => false,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Corporate / Perusahaan',
                'kode' => 'CRP',
                'ket' => 'Pelanggan badan usaha atau instansi',
                'kodedev' => 'CRP',
                'coorporate' => true,
                'urutan' => 2,
                'aktif' => true,
                'wajibttt' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['kode']);
    }
}
