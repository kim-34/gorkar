<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MMgudangSeeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('m_mgudang', [
            [
                'kode' => 'GDG-01',
                'nama' => 'Gudang Utama Prime',
                'ket' => 'Gudang default GOR Prime',
                'ref_magen' => 'GOR-002',
                'isallitem' => true,
                'ref_mkategori' => null,
                'terbatas' => false,
                'idx' => 1,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
                'def' => true,
            ],
            [
                'kode' => 'GDG-02',
                'nama' => 'Gudang Utama Kartini',
                'ket' => 'Gudang default GOR RA Kartini',
                'ref_magen' => 'GOR-001',
                'isallitem' => true,
                'ref_mkategori' => null,
                'terbatas' => false,
                'idx' => 1,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
                'def' => true,
            ],
            [
                'kode' => 'GDG-03',
                'nama' => 'Gudang Kafe Kartini',
                'ket' => 'Gudang minuman GOR RA Kartini',
                'ref_magen' => 'GOR-001',
                'isallitem' => false,
                'ref_mkategori' => 'KT003',
                'terbatas' => true,
                'idx' => 2,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
                'def' => false,
            ],
            [
                'kode' => 'GDG-04',
                'nama' => 'Gudang Kafe Prime',
                'ket' => 'Gudang minuman GOR Prime',
                'ref_magen' => 'GOR-002',
                'isallitem' => false,
                'ref_mkategori' => 'KT003',
                'terbatas' => true,
                'idx' => 2,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
                'def' => false,
            ],
        ], ['kode']);
    }
}
