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
            ]
        ]);
    }
}
