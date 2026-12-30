<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MMgudangSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('m_mgudang')->insert([
            [
                'kode' => 'GDG-01',
                'nama' => 'Gudang Pusat',
                'ref_magen' => 'GOR-002',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GDG-02',
                'nama' => 'Gudang Barat',
                'ref_magen' => 'GOR-001',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GDG-03',
                'nama' => 'Gudang Timur',
                'ref_magen' => 'AGN-03',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GDG-04',
                'nama' => 'Gudang Utara',
                'ref_magen' => 'AGN-04',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GDG-05',
                'nama' => 'Gudang Selatan',
                'ref_magen' => 'AGN-05',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
