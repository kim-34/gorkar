<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MagenSeeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('magen', [
            [
                'kode' => 'GOR-001',
                'nama' => 'Agen GOR RA Kartini',
                'ket' => 'Agen/cabang GOR RA Kartini',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GOR-002',
                'nama' => 'Agen GOR Prime Arena',
                'ket' => 'Agen/cabang GOR Prime Arena',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['kode']);
    }
}
